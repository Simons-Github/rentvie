<?php

return [
    'meta_title' => 'Furnished WG rooms in Vienna',
    'meta_description' => 'Fully furnished WG rooms and studios in Vienna. All-inclusive rent, no guarantor, registration possible, English support.',
    'hero_eyebrow' => 'Vienna coliving',
    'hero_heading' => 'Fully furnished WG rooms in Vienna — move in within days.',
    'hero_lead' => 'All-inclusive rent, no Austrian guarantor, Meldezettel on most listings, and English-speaking support for students and newcomers.',
    'testimonials_heading' => 'What residents say',
    'testimonials_disclaimer' => 'Placeholder testimonials for this demo rebuild.',
    'faq_heading' => 'Questions before you apply',
    'filter_rooms' => 'Filter rooms',
    'find_a_room' => 'Find a room',
    'empty' => 'No rooms match those filters. Try another district or a later move-in date.',
    'pagination_label' => 'Room pagination',
    'previous' => 'Previous',
    'next' => 'Next',
    'page' => 'Page :current of :last',
    'available_from' => 'Available from :date',
    'price_suffix' => '/ month, all-inclusive',
    'registration_possible' => 'Registration possible',
    'filters' => [
        'district' => 'District',
        'all_districts' => 'All districts',
        'min_price' => 'Min €',
        'max_price' => 'Max €',
        'available_from' => 'Available from',
        'room_type' => 'Room type',
        'any_type' => 'Any',
        'home_type' => 'Home type',
        'any_kind' => 'WG or apartment',
    ],
    'room_types' => [
        'single' => 'Single room',
        'double' => 'Double room',
        'studio' => 'Studio',
    ],
    'listing_kinds' => [
        'shared_flat' => 'Shared flat (WG)',
        'apartment' => 'Private apartment',
    ],
    'usps' => [
        [
            'label' => 'Furnished',
            'copy' => 'Desk, bed, and wardrobe ready on day one.',
        ],
        [
            'label' => 'All-inclusive',
            'copy' => 'Electricity, heating, internet, and cleaning in the listed price.',
        ],
        [
            'label' => 'No guarantor',
            'copy' => 'Built for newcomers without Austrian credit history.',
        ],
        [
            'label' => 'Registration possible',
            'copy' => 'Meldezettel support on most listings.',
        ],
        [
            'label' => 'English support',
            'copy' => 'Contracts and onboarding in English.',
        ],
    ],
    'faqs' => [
        [
            'question' => 'What is included in the rent?',
            'answer' => 'The advertised monthly price is all-inclusive: electricity, heating, internet, and shared cleaning. There are no extra Nebenkosten surprises on the demo listings.',
        ],
        [
            'question' => 'Do I need an Austrian guarantor or SCHUFA?',
            'answer' => 'No. The product is designed for international students and city newcomers who do not have local credit history.',
        ],
        [
            'question' => 'Can I get a Meldezettel?',
            'answer' => 'Listings marked “Registration possible” can be used as your official Vienna address. We flag this clearly on every room.',
        ],
        [
            'question' => 'How large is the deposit?',
            'answer' => 'Demo listings typically use an €800 deposit. After you sign the lease, Stripe Checkout (test mode) collects the deposit plus the first month’s rent in one payment. The stay becomes active only after that payment is confirmed.',
        ],
        [
            'question' => 'What is the notice period?',
            'answer' => 'Demo stays are 3–12 months. The bilingual lease uses a simplified one-calendar-month notice to month-end; it is demo copy, not legal advice.',
        ],
        [
            'question' => 'Is RentVie a real rental company?',
            'answer' => 'No. RentVie is an independent portfolio project inspired by real coliving booking platforms in Vienna. It has no connection to existing companies or brands. Bookings are demo-only; Stripe runs in test mode and must not use live keys or real customer data.',
        ],
    ],
    'testimonials' => [
        'giulia' => [
            'name' => 'Giulia, Erasmus',
            'quote' => 'I applied from Bologna, got a decision in two days, and the Meldezettel was ready before lectures started.',
        ],
        'kenji' => [
            'name' => 'Kenji, intern',
            'quote' => 'No guarantor hunt, English answers, and the room was actually as furnished as the photos.',
        ],
        'amelia' => [
            'name' => 'Amelia, master’s student',
            'quote' => 'All-inclusive pricing made the budget honest. Move-in was a set of keys, not a furniture run.',
        ],
    ],
];
