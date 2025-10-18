<?php

namespace Database\Seeders;

use App\Models\Display;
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
        User::factory()->create([
            'id' => 1,
            'name' => 'Latin Ad',
            'email' => 'tumail@gmail.com',
            'password' => bcrypt('1234'),
        ]);

        Display::factory()->create([
            'name' => 'Latin Ad Display 1',
            'user_id' => 1,
            'description' => 'This is a description for Display 1',
            'price_per_day' => 1234.56,
            'resolution_height' => 10,
            'resolution_width' => 20,
            'type' => 'indoor',
        ]);
    }
}
