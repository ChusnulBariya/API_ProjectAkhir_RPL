<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('shipment_id')->constrained('shipments');
            $table->foreignId('driver_id')->constrained('drivers');

            $table->enum('result', ['success', 'failed']);

            // ✅ duration of delivery (minutes)
            $table->unsignedInteger('delivery_duration_minutes')->nullable();

            $table->text('comment')->nullable();
            $table->string('photo_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
