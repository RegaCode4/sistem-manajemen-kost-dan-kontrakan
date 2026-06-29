<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rental_rooms')->cascadeOnDelete();
            $table->string('full_name', 100);
            $table->string('phone', 30);
            $table->string('email', 100)->nullable();
            $table->text('message')->nullable();
            $table->date('preferred_start')->nullable();
            $table->enum('status', ['new', 'contacted', 'approved', 'rejected'])->default('new');
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_requests');
    }
};
