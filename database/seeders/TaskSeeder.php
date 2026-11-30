<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $today = today();

        // Offsets are relative to the day this seeder is run:
        // -2 = two days ago, -1 = yesterday, 0 = today, 1 = tomorrow.
        $tasks = [
            ['title' => 'Complete Laravel routing module', 'status' => 'pending', 'offset' => 0],
            ['title' => 'Review database schema constraints', 'status' => 'completed', 'offset' => 0],
            ['title' => 'Fix CSS layout for welcome page', 'status' => 'pending', 'offset' => 0],
            ['title' => 'Prepare physics laboratory report', 'status' => 'pending', 'offset' => -2],
            ['title' => 'Submit database assignment documentation', 'status' => 'completed', 'offset' => -2],
            ['title' => 'Optimize Maya XGen hair splines', 'status' => 'pending', 'offset' => -1],
            ['title' => 'Test user profile controller methods', 'status' => 'pending', 'offset' => 0],
            ['title' => 'Final repository cleanup and push', 'status' => 'pending', 'offset' => 1],
        ];

        foreach ($tasks as $task) {
            Task::updateOrCreate(
                ['title' => $task['title']],
                [
                    'status' => $task['status'],
                    'task_date' => $today->copy()->addDays($task['offset'])->toDateString(),
                ],
            );
        }
    }
}
