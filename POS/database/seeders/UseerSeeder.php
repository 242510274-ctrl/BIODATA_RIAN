<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UseerSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->count(5)->create();
    }
}
