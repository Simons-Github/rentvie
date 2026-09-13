<?php

use App\Enums\DocumentType;
use App\Enums\LeaseStatus;
use App\Enums\RoleName;
use App\Livewire\ApplicationWizard;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Lease;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(function (): void {
        Cache::flush();
        $this->seed(RoleSeeder::class);
    })
    ->in('Feature');

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(function (): void {
        Cache::flush();
        $this->seed(RoleSeeder::class);
    })
    ->in('Unit');

function applicant(array $attributes = []): User
{
    return User::factory()->applicant()->create($attributes);
}

function validMotivation(): string
{
    return 'I would really like to stay in this furnished Vienna room for my studies.';
}

/**
 * @return array<int, array{type: DocumentType, file: UploadedFile}>
 */
function applicationDocuments(): array
{
    return [
        ['type' => DocumentType::PassportId, 'file' => UploadedFile::fake()->create('passport.pdf', 200, 'application/pdf')],
        ['type' => DocumentType::StudentCertificate, 'file' => UploadedFile::fake()->create('studies.pdf', 200, 'application/pdf')],
    ];
}

function wizardOnReview(User $user, Room $room): Testable
{
    return Livewire::actingAs($user)
        ->test(ApplicationWizard::class, ['room' => $room])
        ->set('desired_move_in', max(now()->toDateString(), $room->available_from->toDateString()))
        ->set('desired_duration_months', 6)
        ->set('motivation', validMotivation())
        ->call('nextStep')
        ->set('passport', UploadedFile::fake()->image('passport.jpg'))
        ->set('student_certificate', UploadedFile::fake()->image('certificate.jpg'))
        ->call('nextStep');
}

function admin(array $attributes = []): User
{
    return User::factory()->admin()->create($attributes);
}

function assignApplicant(User $user): User
{
    $user->assignRole(RoleName::Applicant);

    return $user;
}

function storeDocument(Application $application, array $attributes = []): ApplicationDocument
{
    $path = 'application-documents/'.$application->id.'/'.fake()->uuid().'.pdf';
    Storage::disk($attributes['disk'] ?? 'local')->put($path, 'demo-document');

    return ApplicationDocument::factory()->for($application)->create(array_merge([
        'path' => $path,
        'disk' => 'local',
        'original_name' => 'passport.pdf',
    ], $attributes));
}

function sentLeaseFor(User $user, array $attributes = []): Lease
{
    $application = Application::factory()->for($user, 'user')->accepted()->create();
    $lease = Lease::factory()->for($application)->sent()->create($attributes);
    Storage::disk($lease->contract_pdf_disk)->put($lease->contract_pdf_path, '%PDF-1.4 demo-contract');

    return $lease->fresh();
}

function signedLeaseFor(User $user, array $attributes = []): Lease
{
    $lease = sentLeaseFor($user, $attributes);

    $lease->update([
        'status' => LeaseStatus::Signed,
        'signed_at' => now(),
        'signature_ip' => '127.0.0.1',
        'signature_name' => $user->name,
    ]);

    return $lease->fresh();
}

function stripeWebhook(
    string $type,
    array $object,
    bool $validSignature = true,
    bool $includeSignature = true,
): TestResponse {
    $payload = json_encode([
        'id' => 'evt_test_'.fake()->uuid(),
        'object' => 'event',
        'type' => $type,
        'data' => ['object' => $object],
    ], JSON_THROW_ON_ERROR);

    $headers = [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json',
    ];

    if ($includeSignature) {
        $timestamp = time();
        $secret = (string) config('cashier.webhook.secret');
        $signature = $validSignature
            ? hash_hmac('sha256', $timestamp.'.'.$payload, $secret)
            : 'invalid';

        $headers['HTTP_STRIPE_SIGNATURE'] = "t={$timestamp},v1={$signature}";
    }

    return test()->call('POST', '/stripe/webhook', [], [], [], $headers, $payload);
}
