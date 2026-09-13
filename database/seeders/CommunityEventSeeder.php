<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use RuntimeException;

class CommunityEventSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('CommunityEventSeeder must only run in local or testing environments.');
        }

        $this->call(CommunityEventCatalogSeeder::class);
    }
}
