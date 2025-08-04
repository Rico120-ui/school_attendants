<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\UserProfile;
use Faker\Provider\ar_EG\Address;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Optional: clear users table
        // DB::table('users')->truncate();

        // Seed a test user
        // User::factory()->create([
        //     // 'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // ✅ Call your custom seeders here:
        $this->call([
            ProvinceSeeder::class,
            DistrictSeeder::class,
            CommuneSeeder::class,
            VillageSeeder::class,
            UserProfileUserTypeSeeder::class,
            UserProfileClassSeeder::class,
            SubjectSeeder::class,
            UserProfileSubjectSeeder::class,
            UserProfileSeeder::class,
            AddressSeeder::class, ProvinceSeeder::class,
            DistrictSeeder::class,
            CommuneSeeder::class,
            VillageSeeder::class,
            AddressSeeder::class, 
            UserProfileUserType::class,        

        ]);
    }
}
