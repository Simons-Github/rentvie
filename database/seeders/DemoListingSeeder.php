<?php

namespace Database\Seeders;

use App\Enums\ListingKind;
use App\Enums\RoleName;
use App\Enums\RoomType;
use App\Models\Amenity;
use App\Models\District;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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

        $amenities = collect([
            'Furnished',
            'Wi-Fi',
            'Heating included',
            'Washing machine',
            'Desk',
            'Wardrobe',
            'Shared kitchen',
            'Bike storage',
        ])->map(fn (string $name) => Amenity::query()->updateOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name],
        ));

        $listings = [
            [
                'district' => 2,
                'property' => 'Prater Loft House',
                'kind' => ListingKind::SharedFlat,
                'address' => 'Praterstraße 42',
                'postal' => '1020',
                'lat' => 48.2165,
                'lng' => 16.3922,
                'registration' => true,
                'community_note' => 'Six people share a long kitchen that looks onto the courtyard. Most arrived this semester for internships or Erasmus.',
                'rooms' => [
                    [
                        'title' => 'Sunny single facing the courtyard',
                        'type' => RoomType::Single,
                        'rent' => 79000,
                        'size' => 16,
                        'from' => now()->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1400&q=80',
                        'description' => "Morning light on a quiet courtyard, a desk that actually fits a monitor, and housemates who also just got here. Built for a first Vienna semester, not a show flat.\n\nPraterstraße puts you on the U1 and a short walk from the Prater grounds and the canal cafés. Groceries sit on the same block.\n\nAll-inclusive rent covers electricity, heating, internet, and shared cleaning. Desk, bed, and wardrobe are in the room. You can use this address for your registration confirmation.",
                    ],
                    [
                        'title' => 'Double room with street balcony',
                        'type' => RoomType::Double,
                        'rent' => 109000,
                        'size' => 22,
                        'from' => now()->addDays(5)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1400&q=80',
                        'description' => "A wider room with a street balcony if you work from home or share the stay. You get a proper wardrobe and space for two desks without stacking chairs.\n\nYou look onto Praterstraße, not a courtyard. Trams and the U1 are under the window; the Prater is ten minutes on foot.\n\nAll-inclusive rent, furnished on day one, no Austrian guarantor. Registration confirmation is possible at this house.",
                    ],
                ],
            ],
            [
                'district' => 7,
                'property' => 'Neubau Townhouse',
                'kind' => ListingKind::SharedFlat,
                'address' => 'Kirchengasse 18',
                'postal' => '1070',
                'lat' => 48.2018,
                'lng' => 16.3506,
                'registration' => true,
                'community_note' => 'A walk-up townhouse on Kirchengasse. Evenings often start in the shared kitchen before anyone walks to a bar on Neubaugasse.',
                'rooms' => [
                    [
                        'title' => 'Quiet Altbau single near MuseumsQuartier',
                        'type' => RoomType::Single,
                        'rent' => 87000,
                        'size' => 14,
                        'from' => now()->addDays(3)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=1400&q=80',
                        'description' => "An Altbau single set back from Kirchengasse, quiet enough to work after class. High ceilings, a full desk, and a wardrobe that takes a winter coat.\n\nMuseumsQuartier is a short walk. Spittelberg and the 7th’s side streets sit between you and the Ring.\n\nAll-inclusive rent, no guarantor, furnished. You can register this address in Vienna.",
                    ],
                ],
            ],
            [
                'district' => 9,
                'property' => 'Alsergrund Campus House',
                'kind' => ListingKind::SharedFlat,
                'address' => 'Währinger Straße 61',
                'postal' => '1090',
                'lat' => 48.2224,
                'lng' => 16.3531,
                'registration' => true,
                'community_note' => 'Campus House sits on Währinger Straße. Shared kitchen tables fill up around lecture hours; most people here study or intern in the 9th.',
                'rooms' => [
                    [
                        'title' => 'Desk-ready single for semester stays',
                        'type' => RoomType::Single,
                        'rent' => 74000,
                        'size' => 13,
                        'from' => now()->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=1400&q=80',
                        'description' => "A compact single with a real desk facing the wall, not the bed. Meant for a semester: you unpack a backpack and start work the same evening.\n\nWähringer Straße runs to the university clinics and the U6. A supermarket and a bakery sit under the house.\n\nAll-inclusive rent covers heat, power, internet, and cleaning. Furnished. Registration confirmation is possible.",
                    ],
                    [
                        'title' => 'Corner double with extra wardrobe',
                        'type' => RoomType::Double,
                        'rent' => 98000,
                        'size' => 20,
                        'from' => now()->addDays(10)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1400&q=80',
                        'description' => "Corner windows and a second wardrobe, so two people or a long intern stay do not live out of a suitcase. The desk fits against the quiet wall.\n\nYou are on Währinger Straße in Alsergrund, a tram ride from the Ring and a walk from campus buildings.\n\nAll-inclusive, furnished, no Austrian guarantor. You can use the house as your Vienna address.",
                    ],
                ],
            ],
            [
                'district' => 4,
                'property' => 'Wieden Garden Flat',
                'kind' => ListingKind::Apartment,
                'address' => 'Favoritenstraße 8',
                'postal' => '1040',
                'lat' => 48.1912,
                'lng' => 16.3694,
                'registration' => true,
                'community_note' => 'A private apartment with a small garden off Favoritenstraße. You have your own kitchenette; the courtyard is shared with two other flats.',
                'rooms' => [
                    [
                        'title' => 'Move-in-ready studio with kitchenette',
                        'type' => RoomType::Studio,
                        'rent' => 129000,
                        'size' => 32,
                        'from' => now()->addDays(7)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?auto=format&fit=crop&w=1400&q=80',
                        'description' => "Your own studio if a shared kitchen is not the plan. Kitchenette, desk, and a bed that is not also the sofa. Built for a first Vienna year or a focused internship.\n\nWieden puts you between Hauptbahnhof and Karlsplatz. The garden is small; the U1 is not.\n\nAll-inclusive rent, furnished, no guarantor. Registration confirmation is possible on this apartment.",
                    ],
                ],
            ],
            [
                'district' => 15,
                'property' => 'Westbahnhof Shared House',
                'kind' => ListingKind::SharedFlat,
                'address' => 'Mariahilfer Straße 168',
                'postal' => '1150',
                'lat' => 48.1967,
                'lng' => 16.3372,
                'registration' => false,
                'community_note' => 'A shared house above the markets at Westbahnhof. The kitchen is loud after six. Trains are under the street, not under the floor.',
                'rooms' => [
                    [
                        'title' => 'Bright single above the markets',
                        'type' => RoomType::Single,
                        'rent' => 69000,
                        'size' => 12,
                        'from' => now()->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1400&q=80',
                        'description' => "A bright, compact single if you want Mariahilfer Straße more than quiet. The desk faces the window; the wardrobe takes one season of clothes.\n\nWestbahnhof, the U3, and the Saturday markets sit downstairs. You hear the street. You also walk to most of the 6th and 7th.\n\nAll-inclusive rent, furnished, no guarantor. This house cannot be used for a registration confirmation — say so before you apply if you need a Meldezettel.",
                    ],
                ],
            ],
            [
                'district' => 2,
                'property' => 'Donaukanal House',
                'kind' => ListingKind::SharedFlat,
                'address' => 'Obere Donaustraße 12',
                'postal' => '1020',
                'lat' => 48.2189,
                'lng' => 16.3775,
                'registration' => true,
                'community_note' => 'Housemates here tend to intern in the 2nd or cycle the canal path. The shared kitchen opens onto a narrow balcony over the water.',
                'rooms' => [
                    [
                        'title' => 'Canal-view single with tall windows',
                        'type' => RoomType::Single,
                        'rent' => 91000,
                        'size' => 18,
                        'from' => now()->addDays(14)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1400&q=80',
                        'description' => "Tall windows onto the Donaukanal, not a courtyard wall. The desk sits in the light; the room is for someone who wants the water in the evening, not just a bed.\n\nObere Donaustraße is a walk to Schwedenplatz and a cycle along the canal toward the Prater. Bars on the water fill up after work.\n\nAll-inclusive rent, furnished, no Austrian guarantor. You can register this address.",
                    ],
                    [
                        'title' => 'Compact studio for a first Vienna year',
                        'type' => RoomType::Studio,
                        'rent' => 119000,
                        'size' => 29,
                        'from' => now()->addDays(4)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1502672023488-70e25813eb80?auto=format&fit=crop&w=1400&q=80',
                        'description' => "A compact studio in the same house if you want your own kitchen and still live next to the canal. One room, a proper desk, no sofa-bed compromise.\n\nYou are on the 2nd-district water, minutes from the U4 and the city centre. The house shares a bike cellar.\n\nAll-inclusive, furnished, registration possible. No guarantor.",
                    ],
                ],
            ],
            [
                'district' => 6,
                'property' => 'Mariahilf Walk-up',
                'kind' => ListingKind::SharedFlat,
                'address' => 'Gumpendorfer Straße 55',
                'postal' => '1060',
                'lat' => 48.1954,
                'lng' => 16.3538,
                'registration' => true,
                'community_note' => 'A fourth-floor walk-up on Gumpendorfer Straße. No lift. The shared kitchen is the house living room after Naschmarkt runs.',
                'rooms' => [
                    [
                        'title' => 'High-ceiling single near Naschmarkt',
                        'type' => RoomType::Single,
                        'rent' => 84000,
                        'size' => 15,
                        'from' => now()->addDays(2)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=1400&q=80',
                        'description' => "High ceilings and a single that sits a few minutes from Naschmarkt. Four flights of stairs, no lift — say that before you apply if you move with heavy bags.\n\nMariahilf puts you between the market, Mariahilfer Straße, and the U4. Saturdays are loud downstairs; the room itself is at the back of the house.\n\nAll-inclusive rent, furnished, no guarantor. Registration confirmation is possible.",
                    ],
                ],
            ],
        ];

        foreach ($listings as $listing) {
            $district = District::query()->where('number', $listing['district'])->firstOrFail();

            $property = Property::query()->updateOrCreate(
                ['slug' => Str::slug($listing['property'])],
                [
                    'district_id' => $district->id,
                    'name' => $listing['property'],
                    'kind' => $listing['kind'],
                    'street_address' => $listing['address'],
                    'postal_code' => $listing['postal'],
                    'latitude' => $listing['lat'],
                    'longitude' => $listing['lng'],
                    'registration_possible' => $listing['registration'],
                    'community_note' => $listing['community_note'],
                    'is_published' => true,
                ],
            );

            foreach ($listing['rooms'] as $roomData) {
                $room = Room::query()->updateOrCreate(
                    ['slug' => Str::slug($roomData['title'])],
                    [
                        'property_id' => $property->id,
                        'title' => $roomData['title'],
                        'type' => $roomData['type'],
                        'monthly_rent_cents' => $roomData['rent'],
                        'deposit_cents' => 80000,
                        'size_sqm' => $roomData['size'],
                        'available_from' => $roomData['from'],
                        'description' => $roomData['description'],
                        'video_tour_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                        'is_published' => true,
                    ],
                );

                $room->amenities()->sync($amenities->pluck('id'));

                $room->images()->updateOrCreate(
                    ['is_cover' => true],
                    [
                        'external_url' => $roomData['photo'],
                        'disk' => 'public',
                        'path' => null,
                        'sort_order' => 0,
                    ],
                );
            }
        }
    }
}
