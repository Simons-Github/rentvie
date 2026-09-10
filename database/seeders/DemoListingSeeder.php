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

class DemoListingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@bulldogliving.test'],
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
                'rooms' => [
                    [
                        'title' => 'Sunny single facing the courtyard',
                        'type' => RoomType::Single,
                        'rent' => 79000,
                        'size' => 16,
                        'from' => now()->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1400&q=80',
                    ],
                    [
                        'title' => 'Double room with street balcony',
                        'type' => RoomType::Double,
                        'rent' => 109000,
                        'size' => 22,
                        'from' => now()->addDays(5)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1400&q=80',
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
                'rooms' => [
                    [
                        'title' => 'Quiet Altbau single near MuseumsQuartier',
                        'type' => RoomType::Single,
                        'rent' => 87000,
                        'size' => 14,
                        'from' => now()->addDays(3)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=1400&q=80',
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
                'rooms' => [
                    [
                        'title' => 'Desk-ready single for semester stays',
                        'type' => RoomType::Single,
                        'rent' => 74000,
                        'size' => 13,
                        'from' => now()->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=1400&q=80',
                    ],
                    [
                        'title' => 'Corner double with extra wardrobe',
                        'type' => RoomType::Double,
                        'rent' => 98000,
                        'size' => 20,
                        'from' => now()->addDays(10)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1400&q=80',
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
                'rooms' => [
                    [
                        'title' => 'Move-in-ready studio with kitchenette',
                        'type' => RoomType::Studio,
                        'rent' => 129000,
                        'size' => 32,
                        'from' => now()->addDays(7)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1484154216900-f3a9d8bc8b31?auto=format&fit=crop&w=1400&q=80',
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
                'rooms' => [
                    [
                        'title' => 'Bright single above the markets',
                        'type' => RoomType::Single,
                        'rent' => 69000,
                        'size' => 12,
                        'from' => now()->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1400&q=80',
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
                'rooms' => [
                    [
                        'title' => 'Canal-view single with tall windows',
                        'type' => RoomType::Single,
                        'rent' => 91000,
                        'size' => 18,
                        'from' => now()->addDays(14)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1400&q=80',
                    ],
                    [
                        'title' => 'Compact studio for a first Vienna year',
                        'type' => RoomType::Studio,
                        'rent' => 119000,
                        'size' => 29,
                        'from' => now()->addDays(4)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1536376072261-38c75010dd6b?auto=format&fit=crop&w=1400&q=80',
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
                'rooms' => [
                    [
                        'title' => 'High-ceiling single near Naschmarkt',
                        'type' => RoomType::Single,
                        'rent' => 84000,
                        'size' => 15,
                        'from' => now()->addDays(2)->toDateString(),
                        'photo' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=1400&q=80',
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
                    'community_note' => 'Demo listing for the Bulldog Living rebuild. Fully furnished, all-inclusive rent, English-speaking support.',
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
                        'description' => "Fully furnished {$roomData['type']->label()} in {$property->name}. All-inclusive rent covers electricity, heating, internet, and shared cleaning. Move in within days — no Austrian guarantor required.\n\nThis is demo content for a portfolio rebuild and is not a real listing from Bulldog Real Estate GmbH.",
                        'video_tour_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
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
