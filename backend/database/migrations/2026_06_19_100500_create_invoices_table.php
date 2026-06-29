<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('tenant_contracts')->cascadeOnDelete();
            $table->string('invoice_number', 40)->unique();
            $table->date('period_month');
            $table->decimal('amount', 12, 2);
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->date('due_date');
            $table->enum('status', ['unpaid', 'paid', 'overdue', 'partial'])->default('unpaid');
            $table->timestamps();

            $table->index(['status', 'due_date']);
            $table->unique(['contract_id', 'period_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
