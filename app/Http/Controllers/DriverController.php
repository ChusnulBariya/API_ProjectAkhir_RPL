<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        return response()->json(Driver::latest()->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:35',
            'phone' => [
                'required',
                'string',
                'regex:/^(0)[0-9]{9,13}$/',
            ],
            'address'       => 'required|string',
            'date_of_birth' => 'required|date',
        ]);

        $driver = Driver::create($data);

        return response()->json($driver, 201);
    }

    public function show(Driver $driver)
    {
        return response()->json($driver);
    }

    public function update(Request $request, Driver $driver)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:35',
            'phone' => [
                'required',
                'string',
                'regex:/^(0)[0-9]{9,13}$/',
            ],
            'address'       => 'required|string',
            'date_of_birth' => 'required|date',
        ]);

        $driver->update($data);

        return response()->json($driver);
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();
        return response()->json(null, 204);
    }
}
