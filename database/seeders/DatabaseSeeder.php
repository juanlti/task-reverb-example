<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([


                'name' => 'Test admin',
                'password' => bcrypt('12345'),
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'role' => 'admin',
            ]
        );
        User::factory()->create([

                'name' => 'Test User',
                'password' => bcrypt('12345'),
                'email' => 'user@example.com',
                'email_verified_at' => now(),
                'role' => 'admin',

                ]
        );

        Task::factory(5)->create();
    }
}
