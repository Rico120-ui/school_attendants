<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class UserprofileSubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable FK checks to allow truncation without errors
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('userprofile_subject')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Insert without specifying UserprofileSubjectID, let DB auto-increment
        DB::table('userprofile_subject')->insert([
            [
                'UserprofileID' => 1,  // link user 1
                'SubjectID' => 1,      // with subject 1
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'UserprofileID' => 2,  // link user 2
                'SubjectID' => 1,      // with subject 1 (not 2 as your comment says)
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
