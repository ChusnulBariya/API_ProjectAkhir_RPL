<?php

namespace App\Http\Controllers;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        return response()->json(Vehicle::latest()->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'plate_number' => 'required|string||min:5|max:11|unique:vehicles,plate_number',
            'brand'        => 'required|string|max:15',
            'model'        => 'required|string|max:25',
            'year'  => 'required|digits:4|integer|min:1980|max:2027',
            'capacity_m3'  => 'required|numeric|min:0',
        ]);

        $vehicle = Vehicle::create($data);

        return response()->json($vehicle, 201);
    }

    public function show(Vehicle $vehicle)
    {
        return response()->json($vehicle);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'plate_number' => 'required|string|min:5|max:11|unique:vehicles,plate_number,' . $vehicle->id,
            'brand'        => 'required|string|max:15',
            'model'        => 'required|string|max:25',
            'year'  => 'required|digits:4|integer|min:1980|max:2027',
            'capacity_m3'  => 'required|numeric|min:0',
        ]);

        $vehicle->update($data);

        return response()->json($vehicle);
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return response()->json(null, 204);
    }
}
