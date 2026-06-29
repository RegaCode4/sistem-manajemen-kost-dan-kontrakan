<?php

use App\Models\Invoice;
use App\Models\RentalRoom;
use App\Models\Setting;
use App\Models\TenantContract;
use App\Models\User;
use App\Services\InvoiceService;
use App\Services\PaymentService;
use Illuminate\Support\Carbon;

it('generates one invoice per active contract per month', function () {
    $room = RentalRoom::factory()->occupied()->create();
    TenantContract::factory()->create(['room_id' => $room->id, 'monthly_rent' => 1000000]);

    $service = app(InvoiceService::class);

    $created = $service->generateForAllActiveContracts(Carbon::parse('2026-06-01'));
    expect($created)->toBe(1);

    // Running again for the same month does not duplicate.
    $again = $service->generateForAllActiveContracts(Carbon::parse('2026-06-01'));
    expect($again)->toBe(0);

    expect(Invoice::count())->toBe(1);
});

it('marks an invoice paid once fully settled and updates contract status', function () {
    $room = RentalRoom::factory()->occupied()->create();
    $contract = TenantContract::factory()->create(['room_id' => $room->id, 'monthly_rent' => 1000000]);
    $verifier = User::factory()->create();

    $invoice = Invoice::factory()->unpaid()->create([
        'contract_id' => $contract->id,
        'amount' => 1000000,
        'late_fee' => 0,
        'due_date' => now()->addDays(5)->toDateString(),
    ]);

    app(PaymentService::class)->record($invoice, [
        'amount' => 1000000,
        'paid_at' => now()->toDateString(),
        'method' => 'transfer',
    ], $verifier);

    expect($invoice->fresh()->status)->toBe(Invoice::STATUS_PAID);
    expect($contract->fresh()->payment_status)->toBe(TenantContract::PAYMENT_PAID_AHEAD);
});

it('marks an invoice partial on underpayment', function () {
    $contract = TenantContract::factory()->create(['monthly_rent' => 1000000]);
    $invoice = Invoice::factory()->unpaid()->create([
        'contract_id' => $contract->id,
        'amount' => 1000000,
        'late_fee' => 0,
        'due_date' => now()->addDays(5)->toDateString(),
    ]);

    app(PaymentService::class)->record($invoice, [
        'amount' => 400000,
        'paid_at' => now()->toDateString(),
        'method' => 'cash',
    ]);

    expect($invoice->fresh()->status)->toBe(Invoice::STATUS_PARTIAL);
    expect($invoice->fresh()->outstanding())->toBe(600000.0);
});

it('applies a late fee to an overdue invoice', function () {
    Setting::put('late_fee_enabled', '1');
    Setting::put('late_fee_amount', '50000');

    $invoice = Invoice::factory()->unpaid()->create([
        'amount' => 1000000,
        'late_fee' => 0,
        'due_date' => now()->subDays(2)->toDateString(),
    ]);

    app(InvoiceService::class)->applyLateFee($invoice);

    expect($invoice->fresh()->late_fee)->toBe('50000.00');
    expect($invoice->fresh()->status)->toBe(Invoice::STATUS_OVERDUE);
});

it('can download an invoice as PDF', function () {
    $user = User::factory()->owner()->create();
    $invoice = Invoice::factory()->create();

    $response = $this->actingAs($user)->get(route('invoices.pdf', $invoice));

    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('application/pdf');
});
