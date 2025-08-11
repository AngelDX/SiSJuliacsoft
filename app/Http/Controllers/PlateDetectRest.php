<?php

namespace App\Http\Controllers;

use App\Events\VehiculoNotificado;
use App\Models\Control;
use App\Models\Plate;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class PlateDetectRest extends Controller{

     public function store(Request $request){

        $plate=Plate::create($request->all());
        $vehicle=Vehicle::where('placa',$request->input('number'))->first();
        if($vehicle){
            Control::create([
                'vehicle_id'=>$vehicle->id,
                'condicion'=>$vehicle->condicion,
            ]);
            event(new VehiculoNotificado($vehicle->placa));
        }
        return response()->json($plate, 201); // POST /api/plates
    }
}
