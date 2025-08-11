<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicle1=Vehicle::create([
            #'tipo'=>'CARRO',
            'placa'=>'Z2C-416',
            'color'=>'BLANCO',
            'marca'=>'TOYOTA',
            'modelo'=>'PROBOX',
            'estado'=>'EN CIRCULACIÓN',
            'anotaciones'=>'NINGUNA',
            'sede'=>'JULIACA',
            'categoria'=>'M1: Autos, taxis y SUV',
            'condicion'=>'HABILITADO',
        ]);
        Image::create([
            'url'=>'vehicles/upeu1_vechicle01.jpg',
            'imageable_id'=>$vehicle1->id,
            'imageable_type'=>Vehicle::class,
        ]);

        $vehicle2=Vehicle::create([
            #'tipo'=>'CARRO',
            'placa'=>'Z5Z-374',
            'color'=>'GRIS',
            'marca'=>'JEEP',
            'modelo'=>'COMPASS SPORT',
            'estado'=>'EN CIRCULACIÓN',
            'anotaciones'=>'NINGUNA',
            'sede'=>'JULIACA',

            'categoria'=>'M1: Autos, taxis y SUV',
            'condicion'=>'HABILITADO',
        ]);
        Image::create([
            'url'=>'vehicles/upeu1_vechicle02.jpg',
            'imageable_id'=>$vehicle2->id,
            'imageable_type'=>Vehicle::class,
        ]);

        $vehicle3=Vehicle::create([
            #'tipo'=>'CARRO',
            'placa'=>'D1G-702',
            'color'=>'BLANCO AZUL',
            'marca'=>'MITSUBISHI',
            'modelo'=>'ROSA CUSTOM',
            'estado'=>'EN CIRCULACIÓN',
            'anotaciones'=>'NINGUNA',
            'sede'=>'LIMA',

            'categoria'=>'M3: Buses mayores y articulados',
            'condicion'=>'HABILITADO',
        ]);
        Image::create([
            'url'=>'vehicles/upeu1_vechicle03.jpg',
            'imageable_id'=>$vehicle3->id,
            'imageable_type'=>Vehicle::class,
        ]);

        $vehicle4=Vehicle::create([
            #'tipo'=>'CARRO',
            'placa'=>'Z4W-521',
            'color'=>'AZUL CIELO',
            'marca'=>'KIA',
            'modelo'=>'PICANTO',
            'estado'=>'EN CIRCULACIÓN',
            'anotaciones'=>'NINGUNA',
            'sede'=>'JULIACA',

            'categoria'=>'M1: Autos, taxis y SUV',
            'condicion'=>'HABILITADO',
        ]);
        Image::create([
            'url'=>'vehicles/upeu1_vechicle04.jpg',
            'imageable_id'=>$vehicle4->id,
            'imageable_type'=>Vehicle::class,
        ]);

        $vehicle5=Vehicle::create([
            #'tipo'=>'CARRO',
            'placa'=>'AOR-765',
            'color'=>'GRIS',
            'marca'=>'TOYOTA',
            'modelo'=>'CORONA',
            'estado'=>'EN CIRCULACIÓN',
            'anotaciones'=>'NINGUNA',
            'sede'=>'LIMA',

            'categoria'=>'M1: Autos, taxis y SUV',
            'condicion'=>'HABILITADO',
        ]);
        Image::create([
            'url'=>'vehicles/upeu1_vechicle05.jpg',
            'imageable_id'=>$vehicle5->id,
            'imageable_type'=>Vehicle::class,
        ]);


        $vehicle6=Vehicle::create([
            #'tipo'=>'CARRO',
            'placa'=>'Z2B-690',
            'color'=>'BLANCO',
            'marca'=>'TOYOTA',
            'modelo'=>'COROLLA',
            'estado'=>'EN CIRCULACIÓN',
            'anotaciones'=>'NINGUNA',
            'sede'=>'PUNO',

            'categoria'=>'M1: Autos, taxis y SUV',
            'condicion'=>'HABILITADO',
        ]);
        Image::create([
            'url'=>'vehicles/upeu3_vechicle01.jpg',
            'imageable_id'=>$vehicle6->id,
            'imageable_type'=>Vehicle::class,
        ]);

        $vehicle7=Vehicle::create([
            #'tipo'=>'CARRO',
            'placa'=>'Z6T-232',
            'color'=>'GRIS',
            'marca'=>'GLEEY',
            'modelo'=>'GX3',
            'estado'=>'EN CIRCULACIÓN',
            'anotaciones'=>'NINGUNA',
            'sede'=>'JULIACA',

            'categoria'=>'M1: Autos, taxis y SUV',
            'condicion'=>'HABILITADO',
        ]);
        Image::create([
            'url'=>'vehicles/upeu3_vechicle02.jpg',
            'imageable_id'=>$vehicle7->id,
            'imageable_type'=>Vehicle::class,
        ]);

        $vehicle8=Vehicle::create([
            #'tipo'=>'CARRO',
            'placa'=>'VBS-451',
            'color'=>'BLANCO CLARO',
            'marca'=>'KIA',
            'modelo'=>'SOLUTO',
            'estado'=>'EN CIRCULACIÓN',
            'anotaciones'=>'NINGUNA',
            'sede'=>'AREQUIPA',

            'categoria'=>'M1: Autos, taxis y SUV',
            'condicion'=>'DESHABILITADO',
        ]);
        Image::create([
            'url'=>'vehicles/upeu3_vechicle04.jpg',
            'imageable_id'=>$vehicle8->id,
            'imageable_type'=>Vehicle::class,
        ]);

        $vehicle9=Vehicle::create([
            #'tipo'=>'CARRO',
            'placa'=>'Z6T-232',
            'color'=>'ROJO',
            'marca'=>'JAC',
            'modelo'=>'S2',
            'estado'=>'EN CIRCULACIÓN',
            'anotaciones'=>'NINGUNA',
            'sede'=>'JULIACA',

            'categoria'=>'M1: Autos, taxis y SUV',
            'condicion'=>'HABILITADO',
        ]);
        Image::create([
            'url'=>'vehicles/upeu3_vechicle05.jpg',
            'imageable_id'=>$vehicle9->id,
            'imageable_type'=>Vehicle::class,
        ]);

        $vehicle10=Vehicle::create([
            #'tipo'=>'CARRO',
            'placa'=>'AVA-175',
            'color'=>'AZUL',
            'marca'=>'VOLVO',
            'modelo'=>'XC60',
            'estado'=>'EN CIRCULACIÓN',
            'anotaciones'=>'NINGUNA',
            'sede'=>'LIMA',

            'categoria'=>'M1: Autos, taxis y SUV',
            'condicion'=>'DESHABILITADO',
        ]);
        Image::create([
            'url'=>'vehicles/upeu1_vechicle06.jpg',
            'imageable_id'=>$vehicle10->id,
            'imageable_type'=>Vehicle::class,
        ]);
    }
}
