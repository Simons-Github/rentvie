<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoListingSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('DemoListingSeeder must only run in local or testing environments.');
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@rentvie.test'],
            [
                'name' => 'Alex Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );
        $admin->syncRoles([RoleName::Admin]);

        $applicant = User::query()->updateOrCreate(
            ['email' => 'maya@example.com'],
            [
                'name' => 'Maya Applicant',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );
        $applicant->syncRoles([RoleName::Applicant]);

        $secondApplicant = User::query()->updateOrCreate(
            ['email' => 'jonas@example.com'],
            [
                'name' => 'Jonas Applicant',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );
        $secondApplicant->syncRoles([RoleName::Applicant]);

        $this->call(ListingCatalogSeeder::class);
    }
}
