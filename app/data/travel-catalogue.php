<?php

declare(strict_types=1);

/**
 * Shared travel catalogue (single source of truth for flights & hotels).
 * Popular suggestions on flights.php and hotels.php match the exact records below,
 * so any search outside these routes/cities shows a real empty state.
 * Replace the lookups here with live airline/hotel API calls when keys are connected.
 */

$travelAirports = [
    'LHR' => 'LHR, London',
    'JFK' => 'JFK, New York',
    'CDG' => 'CDG, Paris',
    'LOS' => 'LOS, Lagos',
    'ACC' => 'ACC, Accra',
    'DXB' => 'DXB, Dubai',
    'NBO' => 'NBO, Nairobi',
    'YYZ' => 'YYZ, Toronto',
];

$travelCityByCode = [
    'LHR' => 'London', 'JFK' => 'New York', 'CDG' => 'Paris', 'LOS' => 'Lagos',
    'ACC' => 'Accra',  'DXB' => 'Dubai',    'NBO' => 'Nairobi', 'YYZ' => 'Toronto',
];

$travelDestPhotos = [
    'JFK'      => 'assets/images/dest-newyork.jpg',
    'DXB'      => 'assets/images/dest-dubai.jpg',
    'LHR'      => 'assets/images/dest-london.jpg',
    'CDG'      => 'assets/images/dest-paris.jpg',
    'new york' => 'assets/images/dest-newyork.jpg',
    'dubai'    => 'assets/images/dest-dubai.jpg',
    'london'   => 'assets/images/dest-london.jpg',
    'paris'    => 'assets/images/dest-paris.jpg',
];

$travelCities = ['Paris', 'London', 'Dubai', 'New York', 'Lagos', 'Accra', 'Nairobi', 'Cape Town'];

$travelPopularFlights = [
    ['city' => 'New York', 'country' => 'United States',        'from' => 'LHR', 'to' => 'JFK', 'cabin' => 'Economy',         'price' => '$385', 'image' => 'assets/images/dest-newyork.jpg'],
    ['city' => 'Dubai',    'country' => 'United Arab Emirates', 'from' => 'LHR', 'to' => 'DXB', 'cabin' => 'Economy',         'price' => '$468', 'image' => 'assets/images/dest-dubai.jpg'],
    ['city' => 'London',   'country' => 'United Kingdom',       'from' => 'LOS', 'to' => 'LHR', 'cabin' => 'Economy',         'price' => '$690', 'image' => 'assets/images/dest-london.jpg'],
    ['city' => 'Paris',    'country' => 'France',               'from' => 'JFK', 'to' => 'CDG', 'cabin' => 'Premium economy', 'price' => '$512', 'image' => 'assets/images/dest-paris.jpg'],
];

$travelFlightOffers = [
    'LHR-JFK' => [
        ['id' => 'ab-1234', 'airline' => 'AirBlue Atlantic', 'code' => 'AB 1234', 'badge' => 'BEST', 'dep' => '08:30', 'arr' => '11:45',   'dur' => '7h 15m', 'stops' => 'Direct', 'stops_n' => 0, 'baggage' => 'Cabin + 23 kg checked',     'refund' => 'Free change up to 24h',   'price' => 385, 'color' => '#2F5BFF', 'initials' => 'AB'],
        ['id' => 'ga-702',  'airline' => 'Global Airways',   'code' => 'GA 702',  'badge' => '',     'dep' => '11:20', 'arr' => '14:50',   'dur' => '7h 30m', 'stops' => 'Direct', 'stops_n' => 0, 'baggage' => 'Cabin + 2 × 23 kg checked', 'refund' => 'Refundable with fee',     'price' => 412, 'color' => '#0F9D75', 'initials' => 'GA'],
        ['id' => 'ha-418',  'airline' => 'Horizon Air',      'code' => 'HA 418',  'badge' => 'FLEX', 'dep' => '16:10', 'arr' => '21:30',   'dur' => '9h 20m', 'stops' => '1 stop', 'stops_n' => 1, 'baggage' => 'Cabin + 23 kg checked',     'refund' => 'Free cancellation 48h',   'price' => 368, 'color' => '#7A5CFA', 'initials' => 'HA'],
    ],
    'LHR-DXB' => [
        ['id' => 'em-204',  'airline' => 'SkyGulf Airlines', 'code' => 'SG 204',  'badge' => 'BEST', 'dep' => '09:15', 'arr' => '19:25',   'dur' => '7h 10m', 'stops' => 'Direct', 'stops_n' => 0, 'baggage' => 'Cabin + 30 kg checked',     'refund' => 'Free change up to 24h',   'price' => 468, 'color' => '#0B1F5C', 'initials' => 'SG'],
        ['id' => 'ga-810',  'airline' => 'Global Airways',   'code' => 'GA 810',  'badge' => '',     'dep' => '20:40', 'arr' => '07:05+1', 'dur' => '7h 25m', 'stops' => 'Direct', 'stops_n' => 0, 'baggage' => 'Cabin + 23 kg checked',     'refund' => 'Refundable with fee',     'price' => 492, 'color' => '#0F9D75', 'initials' => 'GA'],
        ['id' => 'ha-505',  'airline' => 'Horizon Air',      'code' => 'HA 505',  'badge' => 'FLEX', 'dep' => '13:05', 'arr' => '01:20+1', 'dur' => '9h 15m', 'stops' => '1 stop', 'stops_n' => 1, 'baggage' => 'Cabin + 23 kg checked',     'refund' => 'Free cancellation 48h',   'price' => 440, 'color' => '#7A5CFA', 'initials' => 'HA'],
    ],
    'LOS-LHR' => [
        ['id' => 'wa-101',  'airline' => 'WestBridge Air',   'code' => 'WB 101',  'badge' => 'BEST', 'dep' => '22:45', 'arr' => '05:25+1', 'dur' => '6h 40m', 'stops' => 'Direct', 'stops_n' => 0, 'baggage' => 'Cabin + 2 × 23 kg checked', 'refund' => 'Free change up to 24h',   'price' => 690, 'color' => '#2F5BFF', 'initials' => 'WB'],
        ['id' => 'ga-315',  'airline' => 'Global Airways',   'code' => 'GA 315',  'badge' => '',     'dep' => '08:20', 'arr' => '15:10',   'dur' => '6h 50m', 'stops' => 'Direct', 'stops_n' => 0, 'baggage' => 'Cabin + 2 × 23 kg checked', 'refund' => 'Refundable with fee',     'price' => 725, 'color' => '#0F9D75', 'initials' => 'GA'],
    ],
    'JFK-CDG' => [
        ['id' => 'af-022',  'airline' => 'EuroLine Air',     'code' => 'EL 022',  'badge' => 'BEST', 'dep' => '18:30', 'arr' => '07:55+1', 'dur' => '7h 25m', 'stops' => 'Direct', 'stops_n' => 0, 'baggage' => 'Cabin + 23 kg checked',     'refund' => 'Free cancellation 48h',   'price' => 512, 'color' => '#0B1F5C', 'initials' => 'EL'],
        ['id' => 'ab-612',  'airline' => 'AirBlue Atlantic', 'code' => 'AB 612',  'badge' => '',     'dep' => '21:15', 'arr' => '10:50+1', 'dur' => '7h 35m', 'stops' => 'Direct', 'stops_n' => 0, 'baggage' => 'Cabin + 23 kg checked',     'refund' => 'Free change up to 24h',   'price' => 540, 'color' => '#2F5BFF', 'initials' => 'AB'],
    ],
];

$travelPopularHotels = [
    ['name' => 'Central Boutique Stay', 'city' => 'Paris',    'country' => 'France',               'perk' => 'Free cancel 48h',  'rating' => '4.8', 'price' => '$164', 'image' => 'assets/images/dest-paris.jpg'],
    ['name' => 'Harbourfront Suites',   'city' => 'Dubai',    'country' => 'United Arab Emirates', 'perk' => 'Breakfast option', 'rating' => '4.9', 'price' => '$189', 'image' => 'assets/images/dest-dubai.jpg'],
    ['name' => 'Victoria Gardens Inn',  'city' => 'London',   'country' => 'United Kingdom',       'perk' => 'Instant voucher',  'rating' => '4.7', 'price' => '$172', 'image' => 'assets/images/dest-london.jpg'],
    ['name' => 'Midtown Glass Tower',   'city' => 'New York', 'country' => 'United States',        'perk' => 'Free cancel 24h',  'rating' => '4.8', 'price' => '$215', 'image' => 'assets/images/dest-newyork.jpg'],
];

$travelHotelInventory = [
    'paris' => [
        ['id' => 'central-boutique-paris', 'name' => 'Central Boutique Stay',  'area' => 'Le Marais, Paris',     'type' => 'Hotels',     'rating' => '4.8', 'reviews' => '1,240', 'free_cancel' => true,  'breakfast' => true,  'room' => 'Deluxe Queen Room',     'price' => 164, 'image' => 'assets/images/dest-paris.jpg'],
        ['id' => 'seine-lofts-paris',      'name' => 'Seine River Lofts',      'area' => 'Saint-Germain, Paris', 'type' => 'Apartments', 'rating' => '4.7', 'reviews' => '642',   'free_cancel' => true,  'breakfast' => false, 'room' => '1-Bedroom Apartment',   'price' => 192, 'image' => 'assets/images/dest-paris.jpg'],
    ],
    'dubai' => [
        ['id' => 'harbourfront-dubai',     'name' => 'Harbourfront Suites',    'area' => 'Dubai Marina, Dubai',  'type' => 'Hotels',     'rating' => '4.9', 'reviews' => '860',   'free_cancel' => true,  'breakfast' => true,  'room' => 'Executive Studio Suite', 'price' => 189, 'image' => 'assets/images/dest-dubai.jpg'],
        ['id' => 'creek-residences-dubai', 'name' => 'Creekside Residences',   'area' => 'Downtown Dubai',       'type' => 'Apartments', 'rating' => '4.6', 'reviews' => '514',   'free_cancel' => false, 'breakfast' => false, 'room' => 'Skyline Suite',         'price' => 149, 'image' => 'assets/images/dest-dubai.jpg'],
    ],
    'london' => [
        ['id' => 'victoria-gardens',       'name' => 'Victoria Gardens Inn',   'area' => 'Kensington, London',   'type' => 'Hotels',     'rating' => '4.7', 'reviews' => '2,105', 'free_cancel' => false, 'breakfast' => true,  'room' => 'Standard King Room',    'price' => 172, 'image' => 'assets/images/dest-london.jpg'],
        ['id' => 'thames-view-london',     'name' => 'Thames View Suites',     'area' => 'South Bank, London',   'type' => 'Apartments', 'rating' => '4.8', 'reviews' => '790',   'free_cancel' => true,  'breakfast' => false, 'room' => 'River Studio',          'price' => 205, 'image' => 'assets/images/dest-london.jpg'],
    ],
    'new york' => [
        ['id' => 'midtown-glass-tower',    'name' => 'Midtown Glass Tower',    'area' => 'Midtown East, New York', 'type' => 'Hotels',   'rating' => '4.8', 'reviews' => '1,830', 'free_cancel' => true,  'breakfast' => false, 'room' => 'City View King Room',   'price' => 215, 'image' => 'assets/images/dest-newyork.jpg'],
        ['id' => 'soho-corner-lofts',      'name' => 'SoHo Corner Lofts',      'area' => 'SoHo, New York',         'type' => 'Apartments','rating' => '4.7', 'reviews' => '418',  'free_cancel' => true,  'breakfast' => true,  'room' => 'Corner Loft Suite',     'price' => 248, 'image' => 'assets/images/dest-newyork.jpg'],
    ],
];
