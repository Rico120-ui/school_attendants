<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $phnomPenh = DB::table('provinces')->where('code', '12')->first();
        $siemReap = DB::table('provinces')->where('code', '17')->first();

        if (!$phnomPenh || !$siemReap) {
            $this->command->warn('Provinces not found. Please run ProvinceSeeder first.');
            return;
        }

        DB::table('districts')->updateOrInsert(
            ['code' => '1201'],
            ['name' => 'Doun Penh', 'province_id' => $phnomPenh->id]
        );

        DB::table('districts')->updateOrInsert(
            ['code' => '1701'],
            ['name' => 'Siem Reap', 'province_id' => $siemReap->id]
        );
    }
}
