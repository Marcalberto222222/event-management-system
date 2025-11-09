<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Organization;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EventSeeder extends Seeder
{
    public function run()
    {
        // Create an organizer user
        $organizer = User::create([
            'name' => 'Tech University',
            'email' => 'tech@university.com',
            'password' => Hash::make('password'),
            'role' => 'organizer',
        ]);

        // Create organization
        $organization = Organization::create([
            'user_id' => $organizer->id,
            'name' => 'Tech University Organization',
            'description' => 'Leading tech education provider',
        ]);

        // Create sample events
        Event::create([
            'organizer_id' => $organizer->id,
            'organization_id' => $organization->id,
            'title' => 'Web Development Workshop',
            'description' => 'Learn HTML, CSS, and JavaScript basics. This hands-on workshop is perfect for beginners who want to start their coding journey.',
            'category' => 'Workshop',
            'event_date' => now()->addDays(10)->setTime(14, 0),
            'location' => 'Room 301, Main Building',
            'max_capacity' => 50,
            'status' => 'published',
        ]);

        Event::create([
            'organizer_id' => $organizer->id,
            'organization_id' => $organization->id,
            'title' => 'Leadership Summit 2025',
            'description' => 'Join us for an inspiring day of leadership talks and networking with industry leaders.',
            'category' => 'Summit',
            'event_date' => now()->addDays(13)->setTime(9, 0),
            'location' => 'Main Auditorium',
            'max_capacity' => 200,
            'status' => 'published',
        ]);

        Event::create([
            'organizer_id' => $organizer->id,
            'organization_id' => $organization->id,
            'title' => 'Graphic Design Basics',
            'description' => 'Introduction to design principles and tools. Learn how to create stunning visuals.',
            'category' => 'Workshop',
            'event_date' => now()->addDays(15)->setTime(15, 0),
            'location' => 'Design Lab',
            'max_capacity' => 30,
            'status' => 'published',
        ]);
    }
}