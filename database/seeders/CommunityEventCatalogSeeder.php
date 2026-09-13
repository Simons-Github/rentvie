<?php

namespace Database\Seeders;

use App\Enums\CommunityEventKind;
use App\Models\CommunityEvent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CommunityEventCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Courtyard barbecue',
                'kind' => CommunityEventKind::Barbecue,
                'description' => 'Grill in the courtyard, bring a side if you like. Vegetarian options on the demo menu. Residents and applicants are welcome.',
                'location' => 'Courtyard, 7th district house',
                'starts_at' => now()->addDays(5)->setTime(18, 0),
                'capacity' => 18,
                'residents_only' => false,
            ],
            [
                'title' => 'Kitchen poker night',
                'kind' => CommunityEventKind::Poker,
                'description' => 'Low-stakes cards at the kitchen table. Chips are for fun; this is a demo event, not gambling.',
                'location' => 'Shared kitchen, 2nd district house',
                'starts_at' => now()->addDays(9)->setTime(20, 0),
                'capacity' => 8,
                'residents_only' => true,
            ],
            [
                'title' => 'Friday beer evening',
                'kind' => CommunityEventKind::Beer,
                'description' => 'A round of drinks in the neighbourhood. Soft drinks too. Good for meeting people in the week you arrive.',
                'location' => 'Nearby Beisl, Neubau',
                'starts_at' => now()->addDays(12)->setTime(19, 30),
                'capacity' => 12,
                'residents_only' => false,
            ],
            [
                'title' => 'Sunday house brunch',
                'kind' => CommunityEventKind::Brunch,
                'description' => 'Slow breakfast in the shared kitchen. Past demo event so the calendar has a history.',
                'location' => 'Shared kitchen, 7th district house',
                'starts_at' => now()->subDays(8)->setTime(11, 0),
                'capacity' => 10,
                'residents_only' => false,
            ],
        ];

        foreach ($events as $event) {
            CommunityEvent::query()->updateOrCreate(
                ['slug' => Str::slug($event['title'])],
                [
                    ...$event,
                    'is_published' => true,
                ],
            );
        }
    }
}
