<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = config('rentvie.showcase.admin_email');
        $adminPassword = $this->requireStrongPassword(
            config('rentvie.showcase.admin_password'),
            'SHOWCASE_ADMIN_PASSWORD',
        );
        $applicantPassword = $this->requireApplicantPassword(
            config('rentvie.showcase.applicant_password'),
        );

        if (! is_string($adminEmail) || $adminEmail === '' || ! filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('SHOWCASE_ADMIN_EMAIL must be a valid email address.');
        }

        $this->call([
            RoleSeeder::class,
            DistrictSeeder::class,
            ListingCatalogSeeder::class,
            CommunityEventCatalogSeeder::class,
        ]);

        $admin = User::query()->updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'RentVie Operator',
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
            ],
        );
        $admin->syncRoles([RoleName::Admin]);

        $applicant = User::query()->updateOrCreate(
            ['email' => 'maya@example.com'],
            [
                'name' => 'Maya Applicant',
                'password' => Hash::make($applicantPassword),
                'email_verified_at' => now(),
            ],
        );
        $applicant->syncRoles([RoleName::Applicant]);

        $secondApplicant = User::query()->updateOrCreate(
            ['email' => 'jonas@example.com'],
            [
                'name' => 'Jonas Applicant',
                'password' => Hash::make($applicantPassword),
                'email_verified_at' => now(),
            ],
        );
        $secondApplicant->syncRoles([RoleName::Applicant]);
    }

    private function requireStrongPassword(mixed $password, string $label): string
    {
        if (! is_string($password) || strlen($password) < 12) {
            throw new RuntimeException("{$label} must be set and at least 12 characters.");
        }

        if (strtolower($password) === 'password') {
            throw new RuntimeException("{$label} must not be the string password.");
        }

        return $password;
    }

    private function requireApplicantPassword(mixed $password): string
    {
        if (! is_string($password) || strlen($password) < 8) {
            throw new RuntimeException('SHOWCASE_APPLICANT_PASSWORD must be set and at least 8 characters.');
        }

        return $password;
    }
}
