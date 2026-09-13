<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            DistrictSeeder::class,
        ]);

        if (app()->environment(['local', 'testing'])) {
            $this->call(DemoListingSeeder::class);
            $this->call(CommunityEventSeeder::class);
        }
    }
}
