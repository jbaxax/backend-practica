<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provincia;
use App\Models\Distrito;
use App\Models\Region;

class UbicacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear Provincias
        $provincias = [
            ['name' => 'Lima'],
            ['name' => 'Arequipa'],
            ['name' => 'Cusco'],
        ];

        foreach ($provincias as $provinciaData) {
            $provincia = Provincia::create($provinciaData);

            // Crear 3 distritos por cada provincia
            $distritos = [];
            switch ($provincia->name) {
                case 'Lima':
                    $distritos = [
                        ['name' => 'Miraflores'],
                        ['name' => 'San Isidro'],
                        ['name' => 'Surco'],
                    ];
                    break;
                case 'Arequipa':
                    $distritos = [
                        ['name' => 'Cayma'],
                        ['name' => 'Cerro Colorado'],
                        ['name' => 'Yanahuara'],
                    ];
                    break;
                case 'Cusco':
                    $distritos = [
                        ['name' => 'Wanchaq'],
                        ['name' => 'Santiago'],
                        ['name' => 'San Sebastián'],
                    ];
                    break;
            }

            foreach ($distritos as $distritoData) {
                $distrito = Distrito::create([
                    'name' => $distritoData['name'],
                    'provincia_id' => $provincia->id,
                ]);

                // Crear 2 regiones por cada distrito
                $regiones = [
                    ['name' => $distritoData['name'] . ' - Zona A'],
                    ['name' => $distritoData['name'] . ' - Zona B'],
                ];

                foreach ($regiones as $regionData) {
                    Region::create([
                        'name' => $regionData['name'],
                        'distrito_id' => $distrito->id,
                    ]);
                }
            }
        }
    }
}
