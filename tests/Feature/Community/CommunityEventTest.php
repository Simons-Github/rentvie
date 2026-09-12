<?php

use App\Enums\CommunityEventKind;
use App\Enums\LeaseStatus;
use App\Filament\Resources\CommunityEvents\Pages\ManageCommunityEvents;
use App\Models\Application;
use App\Models\CommunityEvent;
use App\Models\CommunityEventRsvp;
use App\Models\Lease;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('shows published upcoming events and hides drafts', function () {
    $visible = CommunityEvent::factory()->create([
        'title' => 'Open courtyard barbecue',
        'kind' => CommunityEventKind::Barbecue,
    ]);
    CommunityEvent::factory()->unpublished()->create([
        'title' => 'Secret draft poker night',
    ]);
    CommunityEvent::factory()->past()->create([
        'title' => 'Last week brunch',
    ]);

    $this->get(route('community.index'))
        ->assertOk()
        ->assertSee(__('community.hero_heading'))
        ->assertSee('Open courtyard barbecue')
        ->assertSee($visible->kind->label())
        ->assertDontSee('Secret draft poker night')
        ->assertSee('Last week brunch')
        ->assertSee(__('community.meta_title').' — '.config('app.name'), false);
});

it('links community from the home teaser and public nav', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(__('community.home_teaser_heading'))
        ->assertSee(route('community.index'), false)
        ->assertSee(__('nav.community'));
});

it('shows german community copy after switching locale', function () {
    CommunityEvent::factory()->create(['title' => 'Friday beer evening']);

    $this->from(route('community.index'))
        ->get(route('locale.switch', 'de'))
        ->assertRedirect(route('community.index'));

    $this->get(route('community.index'))
        ->assertOk()
        ->assertSee(__('community.hero_heading', locale: 'de'))
        ->assertSee(__('community.kinds.beer', locale: 'de'))
        ->assertDontSee(__('community.hero_heading', locale: 'en'));
});

it('lets an applicant rsvp and cancel a public event', function () {
    $event = CommunityEvent::factory()->create(['title' => 'Friday beer evening']);
    $tenant = applicant();

    $this->actingAs($tenant)
        ->from(route('community.index'))
        ->post(route('community.rsvp.store', $event))
        ->assertRedirect(route('community.index'))
        ->assertSessionHas('status', __('community.rsvp_confirmed'));

    $this->assertDatabaseHas('community_event_rsvps', [
        'community_event_id' => $event->id,
        'user_id' => $tenant->id,
    ]);

    $this->actingAs($tenant)
        ->from(route('community.index'))
        ->delete(route('community.rsvp.destroy', $event))
        ->assertRedirect(route('community.index'))
        ->assertSessionHas('status', __('community.rsvp_cancelled'));

    $this->assertDatabaseMissing('community_event_rsvps', [
        'community_event_id' => $event->id,
        'user_id' => $tenant->id,
    ]);
});

it('sends guests to login when they try to rsvp', function () {
    $event = CommunityEvent::factory()->create();

    $this->post(route('community.rsvp.store', $event))
        ->assertRedirect(route('login'));

    $this->assertDatabaseCount('community_event_rsvps', 0);
});

it('forbids rsvp on a residents-only event until the lease is signed', function () {
    $event = CommunityEvent::factory()->residentsOnly()->create([
        'title' => 'Kitchen poker night',
    ]);
    $tenant = applicant();

    $this->actingAs($tenant)
        ->get(route('community.index'))
        ->assertOk()
        ->assertSee(__('community.residents_gate'))
        ->assertDontSee(__('community.rsvp'), false);

    $this->actingAs($tenant)
        ->post(route('community.rsvp.store', $event))
        ->assertForbidden();

    signedLeaseFor($tenant);

    expect($tenant->fresh()->isResident())->toBeTrue()
        ->and($tenant->leases()->where('status', LeaseStatus::Signed)->exists())->toBeTrue();

    $this->actingAs($tenant)
        ->from(route('community.index'))
        ->post(route('community.rsvp.store', $event))
        ->assertRedirect(route('community.index'))
        ->assertSessionHas('status', __('community.rsvp_confirmed'));
});

it('rejects a second rsvp when the event is full', function () {
    $event = CommunityEvent::factory()->create(['capacity' => 1]);
    $first = applicant();
    $second = applicant();

    CommunityEventRsvp::factory()->for($event, 'event')->for($first, 'user')->create();

    $this->actingAs($second)
        ->from(route('community.index'))
        ->post(route('community.rsvp.store', $event))
        ->assertRedirect(route('community.index'))
        ->assertSessionHas('error', __('community.rsvp_full'));

    $this->assertDatabaseCount('community_event_rsvps', 1);
});

it('returns 404 when rsvping to an unpublished event', function () {
    $event = CommunityEvent::factory()->unpublished()->create();

    $this->actingAs(applicant())
        ->post(route('community.rsvp.store', $event))
        ->assertNotFound();
});

it('forbids an applicant from cancelling someone else’s rsvp', function () {
    $event = CommunityEvent::factory()->create();
    $owner = applicant();
    $stranger = applicant();

    CommunityEventRsvp::factory()->for($event, 'event')->for($owner, 'user')->create();

    $this->actingAs($stranger)
        ->delete(route('community.rsvp.destroy', $event))
        ->assertForbidden();

    $this->assertDatabaseHas('community_event_rsvps', [
        'community_event_id' => $event->id,
        'user_id' => $owner->id,
    ]);
});

it('lists community events in filament for an admin', function () {
    $event = CommunityEvent::factory()->create(['title' => 'Admin-visible barbecue']);

    $this->actingAs(admin());

    Livewire::test(ManageCommunityEvents::class)
        ->assertOk()
        ->assertSee('Admin-visible barbecue');
});

it('blocks applicants from the filament community resource', function () {
    $this->actingAs(applicant())
        ->get('/admin/community-events')
        ->assertForbidden();
});

it('forbids rsvp on a past event', function () {
    $event = CommunityEvent::factory()->past()->create();

    $this->actingAs(applicant())
        ->post(route('community.rsvp.store', $event))
        ->assertForbidden();

    $this->assertDatabaseCount('community_event_rsvps', 0);
});

it('treats a second rsvp from the same user as idempotent', function () {
    $event = CommunityEvent::factory()->create();
    $tenant = applicant();

    $this->actingAs($tenant)
        ->from(route('community.index'))
        ->post(route('community.rsvp.store', $event))
        ->assertRedirect(route('community.index'));

    $this->actingAs($tenant)
        ->from(route('community.index'))
        ->post(route('community.rsvp.store', $event))
        ->assertRedirect(route('community.index'))
        ->assertSessionHas('status', __('community.rsvp_confirmed'));

    $this->assertDatabaseCount('community_event_rsvps', 1);
});

it('treats signed and payment pending tenants as residents but not draft or sent', function () {
    Storage::fake('local');

    $draftUser = applicant();
    $sentUser = applicant();
    $pendingUser = applicant();

    Lease::factory()->for(Application::factory()->for($draftUser, 'user')->accepted())->create();
    sentLeaseFor($sentUser);

    $pending = signedLeaseFor($pendingUser);
    $pending->update(['status' => LeaseStatus::PaymentPending]);

    expect($draftUser->fresh()->isResident())->toBeFalse()
        ->and($sentUser->fresh()->isResident())->toBeFalse()
        ->and($pendingUser->fresh()->isResident())->toBeTrue();

    $event = CommunityEvent::factory()->residentsOnly()->create();

    $this->actingAs($pendingUser)
        ->from(route('community.index'))
        ->post(route('community.rsvp.store', $event))
        ->assertRedirect(route('community.index'));
});

it('forbids cancelling an rsvp the user does not have', function () {
    $event = CommunityEvent::factory()->create();

    $this->actingAs(applicant())
        ->delete(route('community.rsvp.destroy', $event))
        ->assertForbidden();
});

it('shows an empty state when no events are published', function () {
    $this->get(route('community.index'))
        ->assertOk()
        ->assertSee(__('community.empty'));
});
