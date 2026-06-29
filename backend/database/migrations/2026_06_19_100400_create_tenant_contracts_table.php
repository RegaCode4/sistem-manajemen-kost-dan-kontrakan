<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rental_rooms')->cascadeOnDelete();
            $table->string('tenant_name');
            $table->string('id_number')->nullable();
            $table->string('id_document')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('emergency_contact')->nullable();
            $table->date('contract_start');
            $table->date('contract_end');
            $table->decimal('monthly_rent', 12, 2);
            $table->decimal('deposit_paid', 12, 2)->default(0);
            $table->enum('payment_status', ['current', 'overdue', 'paid_ahead'])->default('current');
            $table->enum('status', ['active', 'terminated', 'completed'])->default('active');
            $table->boolean('is_blacklisted')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['room_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_contracts');
    }
};
