<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::firstOrCreate(
            ['title' => 'Buy groceries'],
            ['status' => 'pending'],
        );

        Task::firstOrCreate(
            ['title' => 'Submit report'],
            ['status' => 'pending'],
        );

        Task::firstOrCreate(
            ['title' => 'Fix login bug'],
            ['status' => 'done'],
        );
    }
}
