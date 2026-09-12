<?php

use App\Enums\RoleName;
use App\Models\Application;
use Illuminate\Support\Facades\Storage;

it('lets an applicant download their own document', function () {
    Storage::fake('local');

    $applicant = applicant();
    $application = Application::factory()->for($applicant, 'user')->create();
    $document = storeDocument($application);

    $this->actingAs($applicant)
        ->get(route('application-documents.show', $document))
        ->assertOk();
});

it('forbids another applicant from downloading a document', function () {
    Storage::fake('local');

    $owner = applicant();
    $stranger = applicant();
    $application = Application::factory()->for($owner, 'user')->create();
    $document = storeDocument($application);

    $this->actingAs($stranger)
        ->get(route('application-documents.show', $document))
        ->assertForbidden();
});

it('lets an admin download any document', function () {
    Storage::fake('local');

    $application = Application::factory()->for(applicant(), 'user')->create();
    $document = storeDocument($application);

    $this->actingAs(admin())
        ->get(route('application-documents.show', $document))
        ->assertOk();
});

it('forbids withdrawing someone elses open application', function () {
    $owner = applicant();
    $stranger = applicant();
    $application = Application::factory()->for($owner, 'user')->create();

    $this->actingAs($stranger)
        ->post(route('applications.withdraw', $application))
        ->assertForbidden();
});

it('does not list another applicants applications on the dashboard', function () {
    $owner = applicant();
    $stranger = applicant();
    $application = Application::factory()->for($owner, 'user')->create();

    $this->actingAs($stranger)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('You have not applied yet')
        ->assertDontSee($application->room->title);
});

it('blocks applicants from the filament panel', function () {
    $this->actingAs(applicant())
        ->get('/admin')
        ->assertForbidden();
});

it('allows admins into the filament panel', function () {
    $this->actingAs(admin())
        ->get('/admin')
        ->assertOk();
});

it('does not grant applicants the admin role', function () {
    $user = applicant();

    expect($user->hasRole(RoleName::Admin))->toBeFalse()
        ->and($user->hasRole(RoleName::Applicant))->toBeTrue();
});

it('returns 404 for a guessed application url', function () {
    $application = Application::factory()->for(applicant(), 'user')->create();

    $this->actingAs(applicant())
        ->get('/applications/'.$application->id)
        ->assertNotFound();
});

it('forbids applicants from opening another application in filament', function () {
    $application = Application::factory()->for(applicant(), 'user')->create();

    $this->actingAs(applicant())
        ->get('/admin/applications/'.$application->id)
        ->assertForbidden();
});

it('returns 404 for a document whose file is missing', function () {
    Storage::fake('local');

    $applicant = applicant();
    $application = Application::factory()->for($applicant, 'user')->create();
    $document = storeDocument($application);

    Storage::disk('local')->delete($document->path);

    $this->actingAs($applicant)
        ->get(route('application-documents.show', $document))
        ->assertNotFound();
});

it('redirects guests away from documents and the dashboard', function () {
    Storage::fake('local');

    $application = Application::factory()->for(applicant(), 'user')->create();
    $document = storeDocument($application);

    $this->get(route('application-documents.show', $document))
        ->assertRedirect(route('login'));

    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});

it('forbids an admin from withdrawing an applicants application', function () {
    $application = Application::factory()->for(applicant(), 'user')->create();

    $this->actingAs(admin())
        ->post(route('applications.withdraw', $application))
        ->assertForbidden();

    expect($application->fresh()->status->isOpen())->toBeTrue();
});
