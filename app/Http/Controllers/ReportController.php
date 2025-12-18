<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index()
    {
        return response()->json(
            Report::with(['shipment.vehicle', 'shipment.supplier', 'driver'])
                ->latest()
                ->get()
        );
    }

    public function store(Request $request)
    {
        // For driver (Flutter) - multipart supported
        $data = $request->validate([
            'shipment_id'                => 'required|exists:shipments,id',
            'driver_id'                  => 'required|exists:drivers,id',
            'result'                     => 'required|in:success,failed',
            'delivery_duration_minutes'  => 'required|integer|min:0',
            'comment'                    => 'required|string',
            'photo'                      => 'required|image|max:4096',
        ]);

        $path = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('reports', 'public');
        }

        $report = Report::create([
            'shipment_id'               => $data['shipment_id'],
            'driver_id'                 => $data['driver_id'],
            'result'                    => $data['result'],
            'delivery_duration_minutes' => $data['delivery_duration_minutes'] ?? null,
            'comment'                   => $data['comment'] ?? null,
            'photo_path'                => $path,
        ]);

        // Sync shipment status from driver report
        $shipment = Shipment::find($data['shipment_id']);
        if ($shipment) {
            $shipment->status = $data['result'] === 'failed'
                ? 'failed'
                : 'completed';
            $shipment->save();
        }

        return response()->json(
            $report->load(['shipment.vehicle', 'shipment.supplier', 'driver']),
            201
        );
    }

    public function show(Report $report)
    {
        return response()->json(
            $report->load(['shipment.vehicle', 'shipment.supplier', 'driver'])
        );
    }

    public function update(Request $request, Report $report)
    {

    }

    public function destroy(Report $report)
    {
        if ($report->photo_path) {
            Storage::disk('public')->delete($report->photo_path);
        }

        $report->delete();
        return response()->json(null, 204);
    }
}
