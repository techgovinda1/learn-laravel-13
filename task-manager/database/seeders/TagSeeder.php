<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Office', 'Urgent'] as $name) {
            Tag::firstOrCreate(['name' => $name]);
        }
    }
}
