<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('mechanic_id')->constrained()->restrictOnDelete();
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('vehicle_name');
            $table->string('plate_number', 20);
            $table->text('complaint');
            $table->string('complaint_photo')->nullable();
            $table->enum('status', ['pending', 'antre', 'dikerjakan', 'selesai', 'dibatalkan'])->default('pending');
            $table->decimal('additional_cost', 12, 2)->default(0);
            $table->string('additional_note')->nullable();
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->timestamps();

            $table->index(['mechanic_id', 'booking_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
