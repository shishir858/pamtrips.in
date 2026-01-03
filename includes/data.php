<?php

function image_exists_rel($relativePath) {
    $absolute = __DIR__ . '/../' . $relativePath;
    return file_exists($absolute);
}

function image_info($relativePath) {
    if (image_exists_rel($relativePath)) {
        return [
            'image' => $relativePath,
            'image_error' => null,
        ];
    }
    return [
        'image' => null,
        'image_error' => 'Missing image: ' . $relativePath,
    ];
}

function multi_images_info($images) {
    $output = [];
    foreach ($images as $img) {
        $output[] = image_info($img);
    }
    return $output;
}

$services = [

    // -------------------------------------------------
    // 🚗 CARS
    // -------------------------------------------------
    'cars' => [

        [
            'type' => 'car',
            'title' => 'Sedan Taxi — Toyota Etios',
            'slug' => 'sedan-taxi-toyota-etios',
            'description' =>
                'Pam Trips offers comfortable and reliable sedan taxis for city travel, airport transfers, and long-distance trips. ' .
                'The Toyota Etios provides a smooth ride, spacious cabin, and professional chauffeur experience—ideal for couples, executives, and solo travelers.',
            'vehicle' => [
                'model' => 'Toyota Etios Sedan',
                'capacity' => '4 passengers + driver',
                'features' => ['AC', 'Comfortable seating', 'Spacious boot', 'Clean interior', 'Music system'],
            ],
            'coverage_areas' => ['Delhi NCR', 'Airport Pick & Drop', 'Agra', 'Jaipur', 'Chandigarh'],
            'images' => multi_images_info([
                'img/Services/etios-1.webp',
                'img/Services/sedan_v_2_copy_2-1576142484.avif'
            ]),
        ],

        [
            'type' => 'car',
            'title' => 'MPV Taxi — Maruti Ertiga',
            'slug' => 'mpv-taxi-maruti-ertiga',
            'description' =>
                'A perfect family MPV for comfortable long drives, hill trips, and outstation travel. ' .
                'The Maruti Ertiga offers flexible seating, powerful AC, and excellent mileage—making it a popular choice among groups and families.',
            'vehicle' => [
                'model' => 'Maruti Suzuki Ertiga',
                'capacity' => '6 passengers + driver',
                'features' => ['AC', 'Reclining seats', 'Large boot', 'Seat belts', 'USB charging'],
            ],
            'coverage_areas' => ['Delhi NCR', 'Shimla', 'Manali', 'Haridwar', 'Rishikesh'],
            'images' => multi_images_info([
                'img/Services/ertiga.png'
            ]),
        ],

        [
            'type' => 'car',
            'title' => 'Hatchback Taxi — WagonR',
            'slug' => 'hatchback-taxi-wagonr',
            'description' =>
                'A budget-friendly city taxi ideal for short distances, office commutes, and quick local rides. ' .
                'The WagonR offers excellent mileage, compact maneuvering, and fast pick-ups across Delhi.',
            'vehicle' => [
                'model' => 'Maruti Suzuki WagonR',
                'capacity' => '4 passengers + driver',
                'features' => ['AC', 'Compact size', 'Efficient mileage', 'Clean cabin'],
            ],
            'coverage_areas' => ['Connaught Place', 'Central Delhi', 'South Delhi', 'West Delhi'],
            'images' => multi_images_info([
                'img/Services/wagon-r-2.avif',
                'img/Services/hatchback_v_5_copy-1576142454.avif'
            ]),
        ],

        [
            'type' => 'car',
            'title' => 'SUV Taxi — Premium SUV Class',
            'slug' => 'suv-taxi-premium',
            'description' =>
                'Premium SUV taxis for long journeys, hill destinations, and luxury travel. ' .
                'These SUVs offer high ground clearance, spacious legroom, and smooth performance—perfect for family tours and group adventures.',
            'vehicle' => [
                'model' => 'SUV Class',
                'capacity' => '6 passengers + driver',
                'features' => ['AC', 'Comfortable seating', 'ABS', 'High ground clearance', 'Music system'],
            ],
            'coverage_areas' => ['Rajasthan', 'Himachal Pradesh', 'Uttarakhand', 'Agra', 'Jaipur'],
            'images' => multi_images_info([
                'img/Services/suv-car.jpg',
                'img/Services/suv_v_2-1576142562.avif'
            ]),
        ],
    ],

    // -------------------------------------------------
    // 🚐 TEMPO TRAVELLERS
    // -------------------------------------------------
    'tempos' => [

        [
            'type' => 'tempo',
            'title' => '7 Seater Tempo Traveller',
            'slug' => '7-seater-tempo-traveller',
            'description' =>
                'A compact 7-seater tempo traveller ideal for small groups, weekend trips, and airport transfers. ' .
                'Comfortable seating, AC cooling, and reliable suspension make it perfect for short and long trips.',
            'vehicle' => [
                'model' => 'Tempo Traveller 7 Seater',
                'capacity' => '7 passengers + driver',
                'features' => ['AC', 'Pushback seats', 'USB charging', 'Ample comfort'],
            ],
            'coverage_areas' => ['Delhi NCR', 'Manali', 'Agra', 'Jaipur', 'Rishikesh'],
            'images' => multi_images_info([
                'img/Services/tempo-img-1.png',
                'img/Services/7-seater-tempo-traveller.webp'
            ]),
        ],

        [
            'type' => 'tempo',
            'title' => '9 Seater Tempo Traveller',
            'slug' => '9-seater-tempo-traveller',
            'description' =>
                'Perfect for family outings and small group travel, the 9-seater tempo traveller provides extra comfort, soft cushioning, and spacious interiors for smooth long-distance journeys.',
            'vehicle' => [
                'model' => 'Tempo Traveller 9 Seater',
                'capacity' => '9 passengers + driver',
                'features' => ['AC', 'Pushback seats', 'Music system', 'Charging points'],
            ],
            'coverage_areas' => ['Delhi NCR', 'Shimla', 'Kasauli', 'Vrindavan', 'Haridwar'],
            'images' => multi_images_info([
                'img/Services/tempo-img-2.png',
                'img/Services/9-seater-tempo-traveller.webp'
            ]),
        ],

        [
            'type' => 'tempo',
            'title' => '12 Seater Tempo Traveller',
            'slug' => '12-seater-tempo-traveller',
            'description' =>
                'A premium 12-seater tempo traveller designed for corporate tours, family vacations, and long-distance travel. ' .
                'Equipped with pushback seats and large luggage space.',
            'vehicle' => [
                'model' => 'Tempo Traveller 12 Seater',
                'capacity' => '12 passengers + driver',
                'features' => ['AC', 'Pushback seats', 'Large luggage', 'Charging points'],
            ],
            'coverage_areas' => ['Delhi NCR', 'Shimla', 'Manali', 'Rishikesh', 'Jaipur'],
            'images' => multi_images_info([
                'img/Services/tempo-img-3.png',
                'img/Services/12-seater-tempo-traveller.webp'
            ]),
        ],

        [
            'type' => 'tempo',
            'title' => '15 Seater Tempo Traveller',
            'slug' => '15-seater-tempo-traveller',
            'description' =>
                'Ideal for medium-sized groups and students, this 15-seater tempo traveller provides high comfort levels, wide windows, and perfectly cushioned seating.',
            'vehicle' => [
                'model' => 'Tempo Traveller 15 Seater',
                'capacity' => '15 passengers + driver',
                'features' => ['AC', 'Pushback seats', 'Ample space', 'LED lighting'],
            ],
            'coverage_areas' => ['Delhi NCR', 'Amritsar', 'Mathura', 'Nainital', 'Agra'],
            'images' => multi_images_info([
                'img/Services/tempo-img-4.jpg',
                'img/Services/15-seater-tempo-traveller.webp'
            ]),
        ],

        [
            'type' => 'tempo',
            'title' => '16 Seater Tempo Traveller',
            'slug' => '16-seater-tempo-traveller',
            'description' =>
                'A large and spacious tempo traveller perfect for corporate teams, pilgrimage groups, and long-distance tours. ' .
                'Superior comfort and enhanced legroom make it a traveler favorite.',
            'vehicle' => [
                'model' => 'Tempo Traveller 16 Seater',
                'capacity' => '16 passengers + driver',
                'features' => ['AC', 'Pushback seats', 'Luggage racks', 'Charging ports'],
            ],
            'coverage_areas' => ['Delhi NCR', 'Char Dham', 'Vaishno Devi', 'Jaipur', 'Rishikesh'],
            'images' => multi_images_info([
                'img/Services/tempo-img-5.webp',
                'img/Services/16-seater-tempo-traveller.webp'
            ]),
        ],

        [
            'type' => 'tempo',
            'title' => '18 Seater Tempo Traveller',
            'slug' => '18-seater-tempo-traveller',
            'description' =>
                'An excellent choice for large groups, school travel, and community tours. ' .
                'The 18-seater traveller is equipped with soft pushback seats, wide aisles, and efficient AC for long routes.',
            'vehicle' => [
                'model' => 'Tempo Traveller 18 Seater',
                'capacity' => '18 passengers + driver',
                'features' => ['AC', 'Pushback seats', 'LED lighting', 'Ample luggage'],
            ],
            'coverage_areas' => ['Delhi NCR', 'Amritsar', 'Agra', 'Mathura', 'Vrindavan'],
            'images' => multi_images_info([
                'img/Services/tempo-img-6.png',
                'img/Services/18-seater-tempo-traveller.webp'
            ]),
        ],

        [
            'type' => 'tempo',
            'title' => 'Tempo Traveller (Standard Model)',
            'slug' => 'tempo-traveller-standard',
            'description' =>
                'A standard tempo traveller suitable for economic group travel, short tours, and local events. ' .
                'Comfortable and budget-friendly for daily use.',
            'vehicle' => [
                'model' => 'Standard Tempo Traveller',
                'capacity' => '10–12 passengers + driver',
                'features' => ['AC', 'Comfortable seats', 'Music system'],
            ],
            'coverage_areas' => ['Delhi NCR', 'Local Tours', 'Short Trips'],
            'images' => multi_images_info([
                'img/Services/tempo-img-8.png',
                'img/Services/tempo-traveller.webp'
            ]),
        ],
    ],

    // -------------------------------------------------
    // 🏞️ TOURS
    // -------------------------------------------------
    'tours' => [

        [
            'type' => 'tour',
            'title' => 'Shimla Manali Tour from Delhi',
            'slug' => 'shimla-manali-tour-delhi',
            'description' =>
                'A breathtaking hill tour covering Shimla and Manali with scenic drives, beautiful landscapes, and famous sightseeing spots.',
            'highlights' => ['Kufri', 'Mall Road', 'Hidimba Temple', 'Solang Valley', 'Atal Tunnel'],
            'itinerary' => ['Day 1: Delhi to Shimla', 'Day 2: Kufri & Local', 'Day 3: Shimla to Manali', 'Day 4: Solang Valley', 'Day 5: Manali Local', 'Day 6: Return to Delhi'],
            'duration' => '5–6 Days',
            'images' => multi_images_info([
                'img/Services/Shimla Manali.jpg'
            ]),
        ],

        [
            'type' => 'tour',
            'title' => 'Char Dham Yatra from Delhi',
            'slug' => 'char-dham-yatra-delhi',
            'description' =>
                'A sacred pilgrimage route covering Yamunotri, Gangotri, Kedarnath, and Badrinath with complete travel assistance.',
            'highlights' => ['Yamunotri', 'Gangotri', 'Kedarnath', 'Badrinath', 'Rishikesh'],
            'itinerary' => ['Delhi → Haridwar', 'Haridwar → Barkot', 'Barkot → Yamunotri', 'Uttarkashi → Gangotri', 'Guptkashi → Kedarnath', 'Kedarnath → Badrinath', 'Return to Delhi'],
            'duration' => '10–12 Days',
            'images' => multi_images_info([
                'img/Services/Chardham Yatra.jpg'
            ]),
        ],

        [
            'type' => 'tour',
            'title' => 'Mathura Vrindavan Temple Tour',
            'slug' => 'mathura-vrindavan-tour',
            'description' =>
                'A divine single-day spiritual tour covering Mathura and Vrindavan temples, heritage sites, and evening aarti.',
            'highlights' => ['Banke Bihari Temple', 'ISKCON Vrindavan', 'Prem Mandir', 'Dwarkadhish Temple'],
            'itinerary' => ['Delhi → Mathura', 'Mathura Temples', 'Vrindavan Sightseeing', 'Evening Aarti → Return'],
            'duration' => '1 Day',
            'images' => multi_images_info([
                'img/Services/Mathura Vrindavan.jpg'
            ]),
        ],

        [
            'type' => 'tour',
            'title' => 'Golden Triangle Tour from Delhi',
            'slug' => 'golden-triangle-tour-delhi',
            'description' =>
                'A world-famous heritage circuit connecting Delhi, Agra, and Jaipur. Includes iconic tourist attractions and guided sightseeing.',
            'highlights' => ['Taj Mahal', 'Agra Fort', 'Amber Fort', 'Hawa Mahal', 'Qutub Minar'],
            'itinerary' => ['Day 1: Delhi Tour', 'Day 2: Delhi → Agra', 'Day 3: Agra → Jaipur', 'Day 4: Jaipur Sightseeing → Delhi'],
            'duration' => '4–5 Days',
            'images' => multi_images_info([
                'img/Services/Golden Triangle Tour.avif'
            ]),
        ],

        [
            'type' => 'tour',
            'title' => 'Amritsar Tour from Delhi',
            'slug' => 'amritsar-tour-delhi',
            'description' =>
                'A peaceful cultural trip covering Amritsar\'s most popular attractions including Golden Temple and Wagah Border.',
            'highlights' => ['Golden Temple', 'Wagah Border', 'Jallianwala Bagh', 'Local Cuisine'],
            'itinerary' => ['Delhi → Amritsar', 'Golden Temple & City Tour', 'Wagah Border Ceremony', 'Return to Delhi'],
            'duration' => '2–3 Days',
            'images' => multi_images_info([
                'img/Services/Amritsar Tour.avif'
            ]),
        ],

        [
            'type' => 'tour',
            'title' => 'Rishikesh Haridwar from Delhi',
            'slug' => 'rishikesh-haridwar-tour-delhi',
            'description' =>
                'A spiritual and adventure tour covering the twin cities of Rishikesh and Haridwar. Experience Ganga Aarti, river rafting, yoga, and ancient temples in the foothills of the Himalayas.',
            'highlights' => ['Ganga Aarti', 'Laxman Jhula', 'Ram Jhula', 'Har Ki Pauri', 'River Rafting', 'Yoga Ashrams'],
            'itinerary' => ['Day 1: Delhi → Haridwar', 'Day 2: Haridwar → Rishikesh', 'Day 3: Rishikesh Sightseeing', 'Day 4: Adventure Activities → Return to Delhi'],
            'duration' => '3–4 Days',
            'images' => multi_images_info([
                'img/home-01/trip/trip-2.jpg'
            ]),
        ],
    ],
];

// -------------------------------------------------
// IMAGE ERROR CHECKER
// -------------------------------------------------
$services_errors = [];

foreach ($services as $category => $items) {
    foreach ($items as $index => $entry) {

        if (!isset($entry['images'])) continue;

        foreach ($entry['images'] as $imgIndex => $imgData) {
            if ($imgData['image_error']) {
                $services_errors[] = [
                    'category' => $category,
                    'index' => $index,
                    'title' => $entry['title'],
                    'error' => $imgData['image_error'],
                ];
            }
        }
    }
}

?>
