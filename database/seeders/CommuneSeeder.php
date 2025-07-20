<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommuneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dounPenh = DB::table('districts')->where('code', '1201')->first();
        $siemReap = DB::table('districts')->where('code', '1701')->first();

        DB::table('communes')->insert([
            [
                'code' => '120101',
                'name' => 'Phsar Thmei',
                'district_id' => $dounPenh->id
            ],
            [
                'code' => '170101',
                'name' => 'Sala Kamraeuk',
                'district_id' => $siemReap->id
            ]
        ]);
    }
}
