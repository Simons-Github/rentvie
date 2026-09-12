<?php

use App\Enums\LeaseStatus;
use App\Enums\RoleName;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Lease;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(fn () => $this->seed(RoleSeeder::class))
    ->in('Feature');

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(fn () => $this->seed(RoleSeeder::class))
    ->in('Unit');

function applicant(array $attributes = []): User
{
    return User::factory()->applicant()->create($attributes);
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
