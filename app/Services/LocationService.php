<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LocationService
{
    public function extract(string $company)
    {
        $response = Http::get(
            'https://nominatim.openstreetmap.org/search',
            [
                'q' => $company,
                'format' => 'jsonv2',
                'addressdetails' => 1,
            ]
        );

        $data = $response->json();
        $location = $data[0] ?? null;

    return [
    'display_name' => $location['display_name'] ?? null,
    'latitude' => $location['lat'] ?? null,
    'longitude' => $location['lon'] ?? null,
    'importance' => $location['importance'] ?? null,
    'osm_type' => $location['osm_type'] ?? null,
    'address' => $location['address'] ?? [],
];
    }
}