<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserProfileClassSeeder extends Seeder
{
    public function run(): void
    {
       DB::statement('SET FOREIGN_KEY_CHECKS=0;'); // Disable FK checks
    DB::table('classes')->truncate();
    DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // Enable FK checks

        DB::table('classes')->insert([
            ['ClassID' => 1, 'Code' => 'CS101', 'Name' => 'Computer Science', 'Description' => 'Intro to computers', 'created_at' => now(), 'updated_at' => now()],
            ['ClassID' => 2, 'Code' => 'MA101', 'Name' => 'Math Basics', 'Description' => 'Basic math', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
