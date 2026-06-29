<?php

namespace App\Console\Commands;

use App\Services\InvoiceService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

#[Signature('invoices:generate {--month= : Target month in YYYY-MM format, defaults to current month}')]
#[Description('Generate monthly rent invoices for all active contracts')]
class GenerateMonthlyInvoices extends Command
{
    public function handle(InvoiceService $invoices): int
    {
        $month = $this->option('month');
        $period = $month ? Carbon::createFromFormat('Y-m', $month)->startOfMonth() : Carbon::now()->startOfMonth();

        $count = $invoices->generateForAllActiveContracts($period);

        $this->info("Generated {$count} invoice(s) for {$period->format('F Y')}.");

        return self::SUCCESS;
    }
}
