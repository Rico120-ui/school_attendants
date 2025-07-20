<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserProfileUserTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;'); // disable FK checks
        DB::table('user_types')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // enable FK checks

        DB::table('user_types')->insert([
            [
                'UsertypeID' => 1,
                'Code' => 'STUD',
                'Name' => 'Student',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'UsertypeID' => 2,
                'Code' => 'TEACH',
                'Name' => 'Teacher',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
         DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
