<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Organization;
use App\Models\Event;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $this->command->info('✅ Super Admin created');

        // Create Organizer
        $organizer = User::create([
            'name' => 'John Organizer',
            'email' => 'organizer@organizer.com',
            'password' => Hash::make('password'),
            'role' => 'organizer',
            'status' => 'active',
        ]);

        $this->command->info('✅ Organizer created');

        // Create Organization for Organizer
        $organization = Organization::create([
            'user_id' => $organizer->id,
            'name' => 'Tech Events Inc.',
            'description' => 'We organize amazing tech events and workshops for students.',
            'email' => 'contact@techevents.com',
            'phone' => '123-456-7890',
            'website' => 'https://techevents.com',
        ]);

        $this->command->info('✅ Organization created');

        // Create Student
        $student = User::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@student.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'student_id' => '2024-12345',
            'status' => 'active',
        ]);

        $this->command->info('✅ Student created');

        // Create Sample Events
        Event::create([
            'organizer_id' => $organizer->id,
            'organization_id' => $organization->id,
            'title' => 'Web Development Workshop',
            'description' => 'Learn the fundamentals of web development with HTML, CSS, and JavaScript. Perfect for beginners!',
            'event_date' => now()->addDays(10)->setTime(14, 0),
            'event_end_time' => now()->addDays(10)->setTime(17, 0),
            'registration_start' => now()->subDays(5),
            'registration_end' => now()->addDays(8),
            'location' => 'Computer Lab 101',
            'max_capacity' => 30,
            'category' => 'Workshop',
            'status' => 'published',
        ]);

        Event::create([
            'organizer_id' => $organizer->id,
            'organization_id' => $organization->id,
            'title' => 'Graphic Design Basics',
            'description' => 'Introduction to graphic design principles and tools like Photoshop and Illustrator.',
            'event_date' => now()->addDays(15)->setTime(10, 0),
            'event_end_time' => now()->addDays(15)->setTime(12, 0),
            'registration_start' => now(),
            'registration_end' => now()->addDays(13),
            'location' => 'Design Studio',
            'max_capacity' => 25,
            'category' => 'Workshop',
            'status' => 'published',
        ]);

        Event::create([
            'organizer_id' => $organizer->id,
            'organization_id' => $organization->id,
            'title' => 'Leadership Seminar',
            'description' => 'Develop your leadership skills and learn how to inspire and motivate teams.',
            'event_date' => now()->addDays(20)->setTime(9, 0),
            'event_end_time' => now()->addDays(20)->setTime(16, 0),
            'location' => 'Main Auditorium',
            'max_capacity' => 100,
            'category' => 'Seminar',
            'status' => 'published',
        ]);

        // Event without registration period (always open)
        Event::create([
            'organizer_id' => $organizer->id,
            'organization_id' => $organization->id,
            'title' => 'Open House Tour',
            'description' => 'Join us for a campus tour and learn about our facilities and programs.',
            'event_date' => now()->addDays(5)->setTime(13, 0),
            'event_end_time' => now()->addDays(5)->setTime(15, 0),
            'location' => 'Main Gate',
            'category' => 'Tour',
            'status' => 'published',
        ]);

        Event::create([
            'organizer_id' => $organizer->id,
            'organization_id' => $organization->id,
            'title' => 'Mobile App Development',
            'description' => 'Learn to build mobile apps using React Native. Build your first app!',
            'event_date' => now()->addDays(25)->setTime(14, 0),
            'event_end_time' => now()->addDays(25)->setTime(18, 0),
            'registration_start' => now(),
            'registration_end' => now()->addDays(23),
            'location' => 'Innovation Lab',
            'max_capacity' => 20,
            'category' => 'Workshop',
            'status' => 'published',
        ]);

        $this->command->info('✅ Sample events created');
        $this->command->info('');
        $this->command->info('🎉 Database seeded successfully!');
        $this->command->info('');
        $this->command->info('Login Credentials:');
        $this->command->info('📧 Admin: admin@admin.com | 🔑 password');
        $this->command->info('📧 Organizer: organizer@organizer.com | 🔑 password');
        $this->command->info('📧 Student: juan@student.com | 🔑 password');
    }
}