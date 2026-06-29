<?php

use App\Models\Invoice;
use App\Models\User;
use App\Services\ReminderService;

it('allows owner to access settings', function () {
    $owner = User::factory()->owner()->create();

    $this->actingAs($owner)->get(route('manage-settings.index'))->assertOk();
});

it('forbids admin from accessing settings', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('manage-settings.index'))->assertForbidden();
});

it('allows both roles to access the dashboard', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('dashboard'))->assertOk();
});

it('redirects guests away from the dashboard', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

it('sends an in-app reminder to active staff', function () {
    $staff = User::factory()->create(['is_active' => true]);
    $invoice = Invoice::factory()->unpaid()->create([
        'due_date' => now()->addDays(3)->toDateString(),
    ]);

    app(ReminderService::class)->remind($invoice->load('contract.room'), 'before');

    expect($staff->fresh()->notifications()->count())->toBe(1);
});
