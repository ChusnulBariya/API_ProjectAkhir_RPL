<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'delivery_date',
        'driver_id',
        'vehicle_id',
        'supplier_id',
        'recipient_address',
        'load_m3',
        'status',
    ];

    protected $casts = [
        'delivery_date' => 'date',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    protected static function booted()
    {
        static::creating(function (Shipment $shipment) {
            // pastikan delivery_date sudah ada
            if (!$shipment->delivery_date) {
                // kalau belum ada, pakai hari ini (boleh disesuaikan)
                $shipment->delivery_date = now();
            }

            // format tanggal jadi ddmmyy
            $date = Carbon::parse($shipment->delivery_date)->format('dmy');

            // cari shipment terakhir pada tanggal yg sama
            $lastShipment = Shipment::whereDate('delivery_date', $shipment->delivery_date)
                ->orderByDesc('code')
                ->first();

            if ($lastShipment && $lastShipment->code) {
                // ambil 4 digit terakhir (nomor urut)
                $lastNumber = (int) substr($lastShipment->code, -4);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            // padding jadi 4 digit, misal 1 -> 0001
            $running = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $shipment->code = "PG-{$date}-{$running}";
        });
    }
}
