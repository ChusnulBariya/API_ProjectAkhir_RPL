<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index()
    {
        $query = Shipment::with(['driver', 'vehicle', 'supplier'])
            ->orderByDesc('delivery_date');

        if (request()->filled('status')) {
            $query->where('status', request('status'));
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'delivery_date'     => 'required|date',
            'driver_id'         => 'required|exists:drivers,id',
            'vehicle_id'        => 'required|exists:vehicles,id',
            'supplier_id'       => 'required|exists:suppliers,id',
            'recipient_address' => 'required|string|max:255',
            'load_m3'           => 'required|numeric|min:0',
        ]);

        $shipment = Shipment::create($data);

        return response()->json(
            $shipment->load(['driver', 'vehicle', 'supplier']),
            201
        );
    }

    public function show(Shipment $shipment)
    {
        return response()->json(
            $shipment->load(['driver', 'vehicle', 'supplier', 'reports'])
        );
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();
        return response()->json(null, 204);
    }
}

