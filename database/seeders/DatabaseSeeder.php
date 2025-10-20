<?php

namespace Database\Seeders;

use App\Models\Display;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    private const DEFAULT_RESOLUTION_HEIGHT = 10;
    private const DEFAULT_RESOLUTION_WIDTH = 20;
    private const PRICE_MIN = 1000;
    private const PRICE_MAX = 5000;
    private const DEFAULT_PASSWORD = '1234';

    public function run(): void
    {
        $users = [
            [
                'id' => 1,
                'name' => 'Latin Ad',
                'email' => 'tumail@gmail.com',
            ],
            [
                'id' => 2,
                'name' => 'Latin Ad 2',
                'email' => 'tumail2@gmail.com',
            ],
        ];

        foreach ($users as $user) {
            User::factory()->create([
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => bcrypt(self::DEFAULT_PASSWORD),
            ]);

            $this->createDisplaysForUser($user['id'], $user['name'], 50);
        }
    }

    private function createDisplaysForUser(int $userId, string $userName, int $count): void
    {
        for ($i = 1; $i <= $count; $i++) {
            Display::factory()->create([
                'name' => "{$userName} Display {$i}",
                'user_id' => $userId,
                'description' => "Description for {$userName} Display {$i}",
                'price_per_day' => rand(self::PRICE_MIN, self::PRICE_MAX) + (rand(0, 99) / 100),
                'resolution_height' => self::DEFAULT_RESOLUTION_HEIGHT,
                'resolution_width' => self::DEFAULT_RESOLUTION_WIDTH,
                'type' => ($i % 2 == 0) ? 'outdoor' : 'indoor',
            ]);
        }
    }
}
