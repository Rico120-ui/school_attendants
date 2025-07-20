<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class userprofile_usertype extends Seeder
{
    public function run(): void
    {
       DB::statement('SET FOREIGN_KEY_CHECKS=0;'); // disable FK checks
        DB::table('userprofile_usertype')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // enable FK checks

        DB::table('userprofile_usertype')->insert([
            [
                'UserprofileID' => 1,
                'UsertypeID' => 1, // Student
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'UserprofileID' => 2,
                'UsertypeID' => 2, // Teacher
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
