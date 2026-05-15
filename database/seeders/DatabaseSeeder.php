<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@uniportal.com',
            'password' => bcrypt('password'),
            'unique_id' => 'ADMIN-001',
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        // Create Proposer
        $proposer = User::create([
            'name' => 'John Proposer',
            'email' => 'proposer@uniportal.com',
            'password' => bcrypt('password'),
            'unique_id' => 'PROP-123',
            'role' => 'proposer',
            'approval_status' => 'approved',
        ]);

        // Create End-User
        User::create([
            'name' => 'Jane Enduser',
            'email' => 'user@uniportal.com',
            'password' => bcrypt('password'),
            'unique_id' => 'USER-456',
            'role' => 'end-user',
            'approval_status' => 'approved',
        ]);

        // Create Pending User
        User::create([
            'name' => 'Pending Proposer',
            'email' => 'pending@uniportal.com',
            'password' => bcrypt('password'),
            'unique_id' => 'PROP-999',
            'role' => 'proposer',
            'approval_status' => 'pending',
        ]);

        // Create some events for the proposer
        \App\Models\Event::create([
            'proposer_id' => $proposer->id,
            'title' => 'Tech Conference 2026',
            'description' => 'A grand technology conference discussing the future of AI and web development.',
            'theme' => 'Technology',
            'category' => 'Conference',
            'location' => 'Silicon Valley, CA',
            'event_date' => now()->addDays(30),
        ]);

        \App\Models\Event::create([
            'proposer_id' => $proposer->id,
            'title' => 'Web Dev Workshop',
            'description' => 'Hands-on workshop on building modern web applications with Laravel.',
            'theme' => 'Education',
            'category' => 'Workshop',
            'location' => 'Online',
            'event_date' => now()->addDays(15),
        ]);
    }
}
