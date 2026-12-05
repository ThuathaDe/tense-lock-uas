<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoomQuestionSeeder::class,
            MaterialSeeder::class,
        ]);
    }
}
