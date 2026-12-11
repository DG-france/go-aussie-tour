<?php

/*
 * Go Aussie Tours catalogue, used by CatalogSeeder. Tour type and travel style wording is copied from goaussietours.com.
 * The source has no destination pages, so destinations only name the region. The packages here are SAMPLE rows that
 * `php artisan source:import` replaces (unpublishes) with the 51 real tours.
 */

return [
    // slug => [name, icon, summary, what to expect (one per line), inclusions (one per line), image stem]
    'tour_types' => [
        'self-drive' => ['Self Drive', 'car', 'Your own wheels, your own schedule. Pre-booked accommodations and a curated route — total freedom with zero hassle.',
            "Pre-booked accommodations\nA curated route\nPremium rental vehicle\n7-day customer support",
            "Rental Car\nFlexible Pace\n3-4 Star Hotels\nCurated Activities", 'au-type-self-drive'],
        'chauffeur-driven' => ['Chauffeur Driven', 'steering', 'Sit back in comfort as your personal chauffeur navigates every mile. Stress-free, indulgent and entirely bespoke.',
            "A dedicated local driver\nHandpicked scenic routes\nComfortable accommodations\n7-day customer support",
            "Private Local Driver\nFlexible Pace\n3-4 Star Hotels\nCurated Activities", 'au-type-chauffeur'],
        'coach-tours' => ['Coach Tours', 'bus', 'Modern air-conditioned coaches and expert local guides take you seamlessly from one iconic landmark to the next.',
            "Premium modern coaches\nExpert local guides\nCarefully planned itineraries\nGreat company",
            "Premium Coach Bus\n3-4 Star Hotel\nCustomized Itinerary\nCurated Activities", 'au-type-coach'],
    ],

    // slug => [name, image stem]
    'destinations' => [
        'new-zealand' => ['New Zealand', 'au-dest-new-zealand'],
        'western-australia' => ['Western Australia', 'au-dest-western-australia'],
        'tasmania' => ['Tasmania', 'au-dest-tasmania'],
        'northern-territory' => ['Northern Territory & Red Centre', 'au-place-uluru'],
        'new-south-wales' => ['New South Wales', 'au-place-sydney'],
        'south-australia' => ['South Australia', 'au-dest-south-australia'],
        'queensland' => ['Queensland', 'au-place-reef'],
        'victoria' => ['Victoria', 'au-dest-victoria'],
    ],

    // Travel styles are the source's themed pages: slug => [name, landing file, image stem]
    'styles' => [
        'luxury' => ['Luxury', 'luxury-tours', 'au-panel-chauffeur'],
        'escorted' => ['Escorted', 'escorted-tours', 'au-type-coach'],
        'group' => ['Group', 'group-tours', 'au-panel-coach'],
        'honeymoon' => ['Honeymoon', 'honeymoon', 'au-place-whitsundays'],
        'private' => ['Private', 'private-tours', 'au-type-chauffeur'],
        'senior' => ['Senior', 'senior-tours', 'au-place-blue-mountains'],
        'small-group' => ['Small Group', 'small-group-tours', 'au-about'],
        'women' => ['Women', 'women-tours', 'au-place-ocean-road'],
    ],

    // destination => tour type of its SAMPLE package
    'samples' => [
        'new-zealand' => 'self-drive', 'western-australia' => 'chauffeur-driven', 'tasmania' => 'coach-tours', 'northern-territory' => 'self-drive',
        'new-south-wales' => 'chauffeur-driven', 'south-australia' => 'coach-tours', 'queensland' => 'self-drive', 'victoria' => 'chauffeur-driven',
    ],
];
