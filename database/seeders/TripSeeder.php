<?php

namespace Database\Seeders;

use App\Models\Trip;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['title' => 'Northern Tanzania Safari', 'slug' => 'northern-tanzania-safari', 'category' => 'safaris', 'duration_nights' => 5, 'description' => 'Explore Tanzania’s northern safari circuit, from the Serengeti plains to the Ngorongoro highlands. Request a reservation and our team will confirm your itinerary and quote.'],
            ['title' => 'Kilimanjaro Trek', 'slug' => 'kilimanjaro-trek', 'category' => 'trekking', 'duration_nights' => 7, 'description' => 'Plan a guided Mount Kilimanjaro adventure with time for acclimatization. Our team will discuss the route, equipment, fitness requirements and availability before confirming your trip.'],
            ['title' => 'Zanzibar Beach Escape', 'slug' => 'zanzibar-beach-escape', 'category' => 'beach', 'duration_nights' => 5, 'description' => 'Unwind on Zanzibar’s coast and discover Swahili culture. Request your dates and we will help arrange an itinerary that combines beaches, local experiences and optional excursions.'],
        ] as $trip) {
            Trip::withTrashed()->firstOrCreate(['slug' => $trip['slug']], $trip);
        }
    }
}
