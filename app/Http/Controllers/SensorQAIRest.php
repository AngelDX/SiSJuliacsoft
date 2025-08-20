<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorQAIRest extends Controller{

    public function store(Request $request){
        // Validar los datos que llegan del sensor
        $validated = $request->validate([
            'location_id' => 'required|exists:locations,id',
            'datetime' => 'required',
            'temperature' => 'nullable|numeric',
            'humidity' => 'nullable|numeric',
            'airquality' => 'nullable|numeric',
            'monoxide' => 'nullable|numeric',
        ]);

        // Crear registro en la BD
        $sensor = Sensor::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Sensor reading stored successfully',
            'data' => $sensor
        ], 201);
    }
}
