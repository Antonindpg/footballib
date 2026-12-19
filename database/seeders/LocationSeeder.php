<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\Province;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Seed de provinces des d'un arxiu JSON
        try {
            foreach (['localidades_espana.json', 'localidades_francia.json'] as $file) {
                $jsonData = file_get_contents(env('APP_TEMP') . $file);
                $locations = json_decode($jsonData, true);
                $provinces = Province::all()->keyBy('name');

                foreach ($locations as $location) {
                    Location::create([
                        'name' => $location['DESCRIPCION'],
                        'province_id' => $provinces[$location['PROVINCIA_ID']]->id,
                    ]);
                }
            }
        } catch (\Exception $e) {
            echo "Error al crear localitats: " . $e->getMessage();
        }
    }
}
