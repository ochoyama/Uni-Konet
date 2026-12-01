<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $studentA = User::firstOrCreate(
            ['email' => 'adolemichaelochoyama@gmail.com'],
            [
                'name' => 'ochoyama',
                'username' => 'ochoyama001',
                'department' => 'Computer Science',
                'level' => '400L',
                'whatsapp' => '08011112222',
                'password' => Hash::make('password123'),
            ]
        );

        // 1. Lost & Found Post
        Post::firstOrCreate(
            ['title' => 'Silver HP Laptop Charger'],
            [
                'user_id' => $studentA->id,
                'type' => 'found_item',
                'description' => 'Found near the back row of Lecture Hall B after the 2 PM class. Has a small blue sticker near the plug.',
                'price' => null,
                'location' => 'Lecture Hall B',
                'status' => 'open',
                'photo_path' => null,
            ]
        );

        // 2. Lost & Found Post
        Post::firstOrCreate(
            ['title' => 'Student ID Card & Keyring'],
            [
                'user_id' => $studentA->id,
                'type' => 'found_item',
                'description' => 'Picked up on the walkway outside the hostel cafeteria. Contact me with your full name and department to claim.',
                'price' => null,
                'location' => 'Hostel Cafeteria Walkway',
                'status' => 'open',
                'photo_path' => null,
            ]
        );

        // 3. Business Post
        Post::firstOrCreate(
            ['title' => 'Full-Stack Web & Coding Tutoring (1 Session)'],
            [
                'user_id' => $studentA->id,
                'type' => 'business_post',
                'description' => 'Hands-on debugging and project walkthrough for PHP, Laravel, Python, or SQLite.',
                'price' => 5000.00,
                'location' => 'Faculty of Science / ICT Hub',
                'status' => 'open',
                'photo_path' => null,
            ]
        );

        // 4. Business Post
        Post::firstOrCreate(
            ['title' => 'Meat Pie & Chapman Combo (Campus Bites)'],
            [
                'user_id' => $studentA->id,
                'type' => 'business_post',
                'description' => 'Warm freshly baked meat pie paired with chilled chapman for lecture breaks around the main library.',
                'price' => 1500.00,
                'location' => 'Faculty of Arts / Library Walk',
                'status' => 'open',
                'photo_path' => null,
            ]
        );
    }
}