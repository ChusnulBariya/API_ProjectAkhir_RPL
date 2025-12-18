<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Supplier;
use App\Models\Shipment;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'drivers'   => Driver::count(),
            'vehicles'  => Vehicle::count(),
            'suppliers' => Supplier::count(),
            'shipments' => Shipment::count(),

            // optional kalau mau ringkasan per status
            'shipments_by_status' => [
                'in_transit' => Shipment::where('status', 'in_transit')->count(),
                'completed'  => Shipment::where('status', 'completed')->count(),
                'failed'     => Shipment::where('status', 'failed')->count(),
            ],
        ]);
    }
}
