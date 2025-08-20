<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
         // Obtenemos la empresa
        $company = Company::where('name', 'UNIVERSIDAD PERUANA UNION')->first();

        if (!$company) {
            $this->command->error('Company not found. Run CompanySeeder first.');
            return;
        }

        // Lista de laboratorios con coordenadas aproximadas (ejemplo)
        $locations = [
            [
                'name' => 'Laboratorio de Redes',
                'type' => 'Laboratory',
                'address' => 'Campus UPeU - Juliaca',
                'latitude' => -15.514876,
                'longitude' => -70.181485
            ],
            [
                'name' => 'Laboratorio de Software',
                'type' => 'Laboratory',
                'address' => 'Campus UPeU - Juliaca',
                'latitude' => -15.515158,
                'longitude' => -70.181397
            ],
            [
                'name' => 'Laboratorio de Ciencia de Datos',
                'type' => 'Laboratory',
                'address' => 'Campus UPeU - Juliaca',
                'latitude' => -15.515055,
                'longitude' => -70.181437
            ],
            [
                'name' => 'Laboratorio de Internet de las Cosas',
                'type' => 'Laboratory',
                'address' => 'Campus UPeU - Juliaca',
                'latitude' => -15.515291,
                'longitude' => -70.182040
            ],
            [
                'name' => 'Laboratorio General',
                'type' => 'Laboratory',
                'address' => 'Campus UPeU - Juliaca',
                'latitude' => -15.489200,
                'longitude' => -70.133900
            ],
        ];

        // Insertar en la base de datos
        foreach ($locations as $loc) {
            Location::create([
                'company_id' => $company->id,
                'name' => $loc['name'],
                'type' => $loc['type'],
                'latitude' => $loc['latitude'],
                'longitude' => $loc['longitude']
            ]);
        }
    }
}
