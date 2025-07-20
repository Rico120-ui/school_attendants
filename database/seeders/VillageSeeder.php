<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VillageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $phsarThmei = DB::table('communes')->where('code', '120101')->first();
        $salaKamraeuk = DB::table('communes')->where('code', '170101')->first();

        DB::table('villages')->insert([
            [
                'code' => '12010101',
                'name' => 'Phsar Thmei I',
                'commune_id' => $phsarThmei->id
            ],
            [
                'code' => '17010101',
                'name' => 'Wat Bo',
                'commune_id' => $salaKamraeuk->id
            ]
        ]);
    }
}
