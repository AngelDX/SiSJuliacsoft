<?php

namespace App\Http\Controllers;

use App\Models\Sensorqai;
use Illuminate\Http\Request;

class SensorQAIRestV2 extends Controller
{
    public function store(Request $request){
        // Validar los datos que llegan del sensor
        $validated = $request->validate([
            'location_id' => 'required|exists:locations,id',
            'datetime' => 'required',
            'temperature' => 'nullable|numeric',
            'humidity' => 'nullable|numeric',
            'AQI' => 'nullable|numeric',
            'TVOC' => 'nullable|numeric',
            'eCO2' => 'nullable|numeric',
        ]);

        // Crear registro en la BD
        $sensor = Sensorqai::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Sensor reading stored successfully',
            'data' => $sensor
        ], 201);
    }
}
