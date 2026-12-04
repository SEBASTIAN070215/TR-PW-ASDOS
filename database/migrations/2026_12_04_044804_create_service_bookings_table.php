<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mechanic_id')->constrained()->cascadeOnDelete();
            $table->string('vehicle_plate');
            $table->string('vehicle_model');
            $table->date('booking_date');
            $table->time('booking_time');
            $table->text('complaint_notes');
            $table->string('complaint_photo')->nullable();
            $table->enum('status', ['Pending', 'Antre', 'Dikerjakan', 'Selesai', 'Dibatalkan'])->default('Pending');
            $table->unsignedInteger('additional_cost')->default(0);
            $table->unsignedInteger('total_cost');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_bookings');
    }
};