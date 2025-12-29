<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        \App\Models\User::factory()->count(3)->has(
            \App\Models\Project::factory()->count(2)->has(
                \App\Models\Task::factory()->count(5)
            )
        )
        ->create();
    }
}
