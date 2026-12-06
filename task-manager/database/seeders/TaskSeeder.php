<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = [
            ['title' => 'Learn Eloquent ORM', 'status' => 'Pending', 'priority' => 'High'],
            ['title' => 'Review Laravel Migrations', 'status' => 'Completed', 'priority' => 'Normal'],
            ['title' => 'Practice Filtering Tasks', 'status' => 'In Progress', 'priority' => 'Normal'],
        ];

        foreach ($tasks as $task) {
            Task::firstOrCreate(['title' => $task['title']], $task);
        }
    }
}
