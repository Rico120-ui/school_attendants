<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserProfileSubjectSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');  // disable FK checks
        DB::table('subjects')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');  // enable FK checks

        DB::table('subjects')->insert([
            ['SubjectID' => 1, 'Code' => 'ENG101', 'Name' => 'English Literature', 'Description' => 'Introduction to English literature.', 'created_at' => now(), 'updated_at' => now()],
            ['SubjectID' => 2, 'Code' => 'MATH101', 'Name' => 'Calculus I', 'Description' => 'Basic differential and integral calculus.', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
