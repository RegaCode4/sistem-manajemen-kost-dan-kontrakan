<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_code')->unique();
            $table->enum('type', ['Standard', 'AC', 'En-Suite'])->default('Standard');
            $table->unsignedSmallInteger('floor')->default(1);
            $table->decimal('monthly_price', 12, 2);
            $table->text('facilities')->nullable();
            $table->unsignedSmallInteger('max_occupants')->default(1);
            $table->decimal('area_m2', 6, 2)->nullable();
            $table->string('photo')->nullable();
            $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['type', 'floor', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_rooms');
    }
};
