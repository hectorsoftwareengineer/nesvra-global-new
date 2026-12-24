<?php

declare(strict_types=1);
/**
 * Shared Travel Data Model (app/dashboard/partials/travel-data.php)
 * Used by flights.php, hotels.php, bookings.php, and passengers.php.
 * Syncs saved travellers (nv_passengers_v1) and confirmed bookings (nv_bookings_v1).
 */

$nvTravelAirports = [
    ['code' => 'LOS', 'city' => 'Lagos',         'country' => 'Nigeria',        'cc' => 'ng', 'airport' => 'Murtala Muhammed Intl'],
    ['code' => 'ABV', 'city' => 'Abuja',         'country' => 'Nigeria',        'cc' => 'ng', 'airport' => 'Nnamdi Azikiwe Intl'],
    ['code' => 'ACC', 'city' => 'Accra',         'country' => 'Ghana',          'cc' => 'gh', 'airport' => 'Kotoka Intl'],
    ['code' => 'NBO', 'city' => 'Nairobi',       'country' => 'Kenya',          'cc' => 'ke', 'airport' => 'Jomo Kenyatta Intl'],
    ['code' => 'JNB', 'city' => 'Johannesburg',  'country' => 'South Africa',   'cc' => 'za', 'airport' => 'O.R. Tambo Intl'],
    ['code' => 'CPT', 'city' => 'Cape Town',     'country' => 'South Africa',   'cc' => 'za', 'airport' => 'Cape Town Intl'],
    ['code' => 'LHR', 'city' => 'London',        'country' => 'United Kingdom', 'cc' => 'gb', 'airport' => 'London Heathrow'],
    ['code' => 'CDG', 'city' => 'Paris',         'country' => 'France',         'cc' => 'fr', 'airport' => 'Charles de Gaulle'],
    ['code' => 'DXB', 'city' => 'Dubai',         'country' => 'UAE',            'cc' => 'ae', 'airport' => 'Dubai Intl'],
    ['code' => 'JFK', 'city' => 'New York',      'country' => 'United States',  'cc' => 'us', 'airport' => 'John F. Kennedy Intl'],
    ['code' => 'IST', 'city' => 'Istanbul',      'country' => 'Turkey',         'cc' => 'tr', 'airport' => 'Istanbul Airport'],
    ['code' => 'YYZ', 'city' => 'Toronto',       'country' => 'Canada',         'cc' => 'ca', 'airport' => 'Toronto Pearson Intl'],
];

$nvTravelAirlines = [
    ['code' => 'BA', 'name' => 'British Airways', 'color' => '#075AAA'],
    ['code' => 'EK', 'name' => 'Emirates',        'color' => '#D71921'],
    ['code' => 'QR', 'name' => 'Qatar Airways',   'color' => '#5C0632'],
    ['code' => 'KQ', 'name' => 'Kenya Airways',   'color' => '#B91C1C'],
    ['code' => 'P4', 'name' => 'Air Peace',       'color' => '#0B3B8C'],
    ['code' => 'LH', 'name' => 'Lufthansa',       'color' => '#05164D'],
    ['code' => 'DL', 'name' => 'Delta Air Lines', 'color' => '#003366'],
];

$nvTravelHotels = [
    ['id' => 'HTL-101', 'city' => 'London',    'cc' => 'gb', 'name' => 'The Hoxton, Shoreditch',          'area' => 'East London',     'stars' => 4, 'rate' => 218.00, 'board' => 'Breakfast included', 'cancel' => 'Free cancellation', 'img' => '../assets/images/dest-london.jpg'],
    ['id' => 'HTL-102', 'city' => 'London',    'cc' => 'gb', 'name' => 'Park Plaza Westminster Bridge',   'area' => 'South Bank',      'stars' => 4, 'rate' => 264.00, 'board' => 'Room only',          'cancel' => 'Free cancellation', 'img' => '../assets/images/travel-hotel.jpg'],
    ['id' => 'HTL-103', 'city' => 'Dubai',     'cc' => 'ae', 'name' => 'Address Downtown Dubai',          'area' => 'Downtown Dubai',  'stars' => 5, 'rate' => 340.00, 'board' => 'Breakfast included', 'cancel' => 'Free cancellation', 'img' => '../assets/images/dest-dubai.jpg'],
    ['id' => 'HTL-104', 'city' => 'Paris',     'cc' => 'fr', 'name' => 'Hotel Le Six & Spa',              'area' => 'Saint-Germain',   'stars' => 4, 'rate' => 245.00, 'board' => 'Breakfast included', 'cancel' => 'Free cancellation', 'img' => '../assets/images/dest-paris.jpg'],
    ['id' => 'HTL-105', 'city' => 'New York',  'cc' => 'us', 'name' => 'Arlo Midtown Manhattan',          'area' => 'Midtown West',    'stars' => 4, 'rate' => 279.00, 'board' => 'Room only',          'cancel' => 'Free cancellation', 'img' => '../assets/images/dest-newyork.jpg'],
    ['id' => 'HTL-106', 'city' => 'Lagos',     'cc' => 'ng', 'name' => 'Eko Hotel & Suites',              'area' => 'Victoria Island', 'stars' => 5, 'rate' => 195.00, 'board' => 'Breakfast included', 'cancel' => 'Free cancellation', 'img' => '../assets/images/travel-hotel.jpg'],
    ['id' => 'HTL-107', 'city' => 'Accra',     'cc' => 'gh', 'name' => 'Kempinski Hotel Gold Coast City', 'area' => 'Ridge, Accra',    'stars' => 5, 'rate' => 235.00, 'board' => 'Breakfast included', 'cancel' => 'Free cancellation', 'img' => '../assets/images/travel-hotel.jpg'],
    ['id' => 'HTL-108', 'city' => 'Nairobi',   'cc' => 'ke', 'name' => 'Sankara Nairobi, Autograph',      'area' => 'Westlands',       'stars' => 5, 'rate' => 210.00, 'board' => 'Breakfast included', 'cancel' => 'Free cancellation', 'img' => '../assets/images/travel-hotel.jpg'],
    ['id' => 'HTL-109', 'city' => 'Cape Town', 'cc' => 'za', 'name' => 'Radisson Blu Hotel Waterfront',   'area' => 'V&A Waterfront',  'stars' => 5, 'rate' => 228.00, 'board' => 'Breakfast included', 'cancel' => 'Free cancellation', 'img' => '../assets/images/travel-hotel.jpg'],
];

$nvPassengersSeed = [
    ['id' => 'PAX-101', 'first' => 'Ada',    'last' => 'Okafor',  'dob' => '1990-04-12', 'cc' => 'NG', 'nationality' => 'Nigeria',        'passport' => 'A09482711', 'expiry' => '2029-08-19', 'email' => 'ada.okafor@nesvra.example'],
    ['id' => 'PAX-102', 'first' => 'Chidi',  'last' => 'Okafor',  'dob' => '1988-11-03', 'cc' => 'NG', 'nationality' => 'Nigeria',        'passport' => 'A07119044', 'expiry' => '2027-02-10', 'email' => 'chidi.okafor@example.com'],
    ['id' => 'PAX-103', 'first' => 'Kofi',   'last' => 'Mensah',  'dob' => '1994-06-25', 'cc' => 'GH', 'nationality' => 'Ghana',          'passport' => 'G28491022', 'expiry' => '2030-05-14', 'email' => 'kofi.mensah@example.com'],
];

$nvBookingsSeed = [
    ['id' => 'BKG-4901', 'pnr' => 'BA7X9K', 'type' => 'Flight', 'title' => 'LOS to LHR (Return)',             'sub' => 'British Airways BA 074 · Economy · 23kg bag', 'traveller' => 'Ada Okafor',   'travel_date' => '2027-01-18', 'created' => 'Nov 21, 2026', 'usd' => 940.00,  'status' => 'Confirmed', 'ref' => 'TXN-991021'],
    ['id' => 'BKG-4884', 'pnr' => 'HX4412', 'type' => 'Hotel',  'title' => 'The Hoxton, Shoreditch (3 nights)','sub' => 'East London · Cosy Double · Breakfast',       'traveller' => 'Ada Okafor',   'travel_date' => '2027-01-19', 'created' => 'Nov 21, 2026', 'usd' => 654.00,  'status' => 'Confirmed', 'ref' => 'TXN-991022'],
    ['id' => 'BKG-4850', 'pnr' => 'EK9M2Q', 'type' => 'Flight', 'title' => 'ABV to DXB (One way)',            'sub' => 'Emirates EK 786 · Business · 40kg bag',       'traveller' => 'Chidi Okafor', 'travel_date' => '2027-02-04', 'created' => 'Nov 14, 2026', 'usd' => 1280.00, 'status' => 'Pending',   'ref' => 'TXN-989440'],
    ['id' => 'BKG-4792', 'pnr' => 'KQ3R8N', 'type' => 'Flight', 'title' => 'NBO to ACC (One way)',            'sub' => 'Kenya Airways KQ 508 · Economy',              'traveller' => 'Kofi Mensah',  'travel_date' => '2026-11-02', 'created' => 'Oct 18, 2026', 'usd' => 415.00,  'status' => 'Cancelled', 'ref' => 'TXN-984210'],
];
