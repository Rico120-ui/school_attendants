<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserProfileUserType extends Seeder
{
    public function run(): void
    {
        // Temporarily disable foreign key checks
        Schema::disableForeignKeyConstraints();

        // Truncate the table
        DB::table('userprofile_usertype')->truncate();

        // Re-enable foreign key checks
        Schema::enableForeignKeyConstraints();
        DB::table('userprofile_usertype')->insert([
            ['UserprofileID' => 1, 'UsertypeID' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['UserprofileID' => 2, 'UsertypeID' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
       
    }
}
