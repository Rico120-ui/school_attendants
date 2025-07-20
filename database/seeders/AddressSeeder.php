<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Disable foreign key checks for truncate
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('addresses')->truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            // Define our sample addresses with location codes
            $addresses = [
                [
                    'code' => 'ADD001',
                    'street' => 'Norodom Boulevard, Building A',
                    'location_codes' => [
                        'province' => '12',
                        'district' => '1201',
                        'commune' => '120101',
                        'village' => '12010101'
                    ]
                ],
                [
                    'code' => 'ADD002',
                    'street' => 'Street 51, House #12',
                    'location_codes' => [
                        'province' => '17',
                        'district' => '1701',
                        'commune' => '170101',
                        'village' => '17010101'
                    ]
                ]
            ];

            foreach ($addresses as $addressData) {
                $this->createAddress($addressData);
            }

            Log::info('AddressSeeder completed successfully.');

        } catch (\Exception $e) {
            Log::error('AddressSeeder failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create a single address record with validation
     */
    protected function createAddress(array $addressData): void
    {
        $locationCodes = $addressData['location_codes'];

        // Find each location with validation
        $province = $this->findLocationOrFail('provinces', $locationCodes['province'], 'Province');
        $district = $this->findLocationOrFail('districts', $locationCodes['district'], 'District');
        $commune = $this->findLocationOrFail('communes', $locationCodes['commune'], 'Commune');
        $village = $this->findLocationOrFail('villages', $locationCodes['village'], 'Village');

        // Verify hierarchical relationships
        $this->validateHierarchy($province, $district, $commune, $village);

        DB::table('addresses')->insert([
            'code' => $addressData['code'],
            'street' => $addressData['street'],
            'province_id' => $province->id,
            'district_id' => $district->id,
            'commune_id' => $commune->id,
            'village_id' => $village->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Find location record or throw exception
     */
    protected function findLocationOrFail(string $table, string $code, string $type): object
    {
        $location = DB::table($table)->where('code', $code)->first();

        if (!$location) {
            throw new \RuntimeException("$type with code $code not found in $table table");
        }

        return $location;
    }

    /**
     * Validate that locations are hierarchically correct
     */
    protected function validateHierarchy(object $province, object $district, object $commune, object $village): void
    {
        if ($district->province_id != $province->id) {
            throw new \RuntimeException(
                "District {$district->code} does not belong to province {$province->code}"
            );
        }

        if ($commune->district_id != $district->id) {
            throw new \RuntimeException(
                "Commune {$commune->code} does not belong to district {$district->code}"
            );
        }

        if ($village->commune_id != $commune->id) {
            throw new \RuntimeException(
                "Village {$village->code} does not belong to commune {$commune->code}"
            );
        }
    }
}