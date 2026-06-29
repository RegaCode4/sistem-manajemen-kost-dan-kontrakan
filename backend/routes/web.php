<?php

use App\Http\Controllers\InvoicePdfController;
use App\Http\Controllers\ReportExportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', 'pages::dashboard')->name('dashboard');

    // Rooms
    Route::livewire('rooms', 'pages::rooms.index')->name('rooms.index');
    Route::livewire('rooms/create', 'pages::rooms.form')->name('rooms.create');
    Route::livewire('rooms/{room}/edit', 'pages::rooms.form')->name('rooms.edit');
    Route::livewire('rooms/{room}', 'pages::rooms.show')->name('rooms.show');

    // Tenants & contracts
    Route::livewire('contracts', 'pages::contracts.index')->name('contracts.index');
    Route::livewire('contracts/create', 'pages::contracts.form')->name('contracts.create');
    Route::livewire('contracts/{contract}/edit', 'pages::contracts.form')->name('contracts.edit');
    Route::livewire('contracts/{contract}', 'pages::contracts.show')->name('contracts.show');

    // Invoices & payments
    Route::livewire('invoices', 'pages::invoices.index')->name('invoices.index');
    Route::livewire('invoices/{invoice}', 'pages::invoices.show')->name('invoices.show');
    Route::get('invoices/{invoice}/pdf', [InvoicePdfController::class, 'download'])->name('invoices.pdf');
    Route::livewire('payments', 'pages::payments.index')->name('payments.index');

    // Expenses
    Route::livewire('expenses', 'pages::expenses.index')->name('expenses.index');

    // Reports
    Route::livewire('reports', 'pages::reports.index')->name('reports.index');
    Route::get('reports/pdf', [ReportExportController::class, 'pdf'])->name('reports.pdf');
    Route::get('reports/excel', [ReportExportController::class, 'excel'])->name('reports.excel');

    // Maintenance
    Route::livewire('maintenance', 'pages::maintenance.index')->name('maintenance.index');

    // Booking requests
    Route::livewire('bookings', 'pages::bookings.index')->name('bookings.index');

    // Settings (owner only)
    Route::middleware('role:owner')->group(function () {
        Route::livewire('manage-settings', 'pages::manage-settings.index')->name('manage-settings.index');
        Route::livewire('manage-settings/users', 'pages::manage-settings.users')->name('manage-settings.users');
    });
});

require __DIR__.'/settings.php';
