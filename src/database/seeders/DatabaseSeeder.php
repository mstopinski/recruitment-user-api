<?php

namespace Database\Seeders;

use App\Models\Email;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Known test users for easy manual testing
        $testUsers = [
            [
                'first_name' => 'Jan',
                'last_name' => 'Kowalski',
                'phone_number' => '+48123456789',
                'emails' => ['jan@example.com', 'kowalski@example.com'],
            ],
            [
                'first_name' => 'Anna',
                'last_name' => 'Nowak',
                'phone_number' => '+48987654321',
                'emails' => ['anna@example.com', 'nowak@example.com', 'anna.nowak@example.com'],
            ],
            [
                'first_name' => 'Piotr',
                'last_name' => 'Wiśniewski',
                'phone_number' => '+48111222333',
                'emails' => ['piotr@example.com'],
            ],
        ];

        foreach ($testUsers as $userData) {
            $emails = $userData['emails'];
            unset($userData['emails']);

            $user = User::create($userData);

            foreach ($emails as $email) {
                $user->emails()->create(['email' => $email]);
            }
        }

        // Additional random users
        User::factory(5)->create()->each(function (User $user) {
            Email::factory(rand(1, 3))->create(['user_id' => $user->id]);
        });
    }
}
