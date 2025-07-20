<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserProfileSeeder extends Seeder
{
   public function run(): void
{
    DB::statement('SET FOREIGN_KEY_CHECKS=0;'); // Disable FK checks
    DB::table('user_profiles')->truncate();
    DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // Enable FK checks

    $users = [
            [
                'first_name' => 'Sok',
                'last_name' => 'Dara',
                
                'gender' => 'Male',
                'dob' => '2000-01-01',
                'AddressID' => 1,
                'email' => 'sokdara@gmail.com',
                'phone' => '012345678',
                'session' => 'Morning',
                'photo' => null,
                'Attendance_ID_int' => null,
                'password' => Hash::make('123'),
                'UsertypeID' => 1,
                'ClassID' => 1,
                'SubjectID' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Chan',
                'last_name' => 'Sreyneang',
                'gender' => 'Female',
                'dob' => '2001-05-15',
                'AddressID' => 2,
                'email' => 'sreyneang@gmail.com',
                'phone' => '098765432',
                'session' => 'Afternoon',
                'photo' => null,
                'Attendance_ID_int' => null,
                'password' => Hash::make('123'),
                'UsertypeID' => 2,
                'ClassID' => 2,
                'SubjectID' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Auto-generate username as "First-Last"
        foreach ($users as &$user) {
            $user['username'] = $user['first_name'] . '-' . $user['last_name'];
        }

        DB::table('user_profiles')->insert($users);
    }
}
