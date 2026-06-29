<?php

use App\Services\ReportService;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Laporan Keuangan')] class extends Component {
    public string $preset = 'this_month';
    public string $from = '';
    public string $to = '';

    public function mount(): void
    {
        $this->from = now()->startOfMonth()->toDateString();
        $this->to = now()->endOfMonth()->toDateString();
    }

    public function applyPreset(): void
    {
        match ($this->preset) {
            'this_month' => [$this->from = now()->startOfMonth()->toDateString(), $this->to = now()->endOfMonth()->toDateString()],
            'last_month' => [$this->from = now()->subMonth()->startOfMonth()->toDateString(), $this->to = now()->subMonth()->endOfMonth()->toDateString()],
            'this_year' => [$this->from = now()->startOfYear()->toDateString(), $this->to = now()->endOfYear()->toDateString()],
            default => null,
        };
    }

    #[Computed]
    public function fromDate(): Carbon
    {
        return Carbon::parse($this->from)->startOfDay();
    }

    #[Computed]
    public function toDate(): Carbon
    {
        return Carbon::parse($this->to)->endOfDay();
    }

    #[Computed]
    public function summary(): array
    {
        return app(ReportService::class)->financialSummary($this->fromDate, $this->toDate);
    }

    #[Computed]
    public function byCategory(): array
    {
        return app(ReportService::class)->expensesByCategory($this->fromDate, $this->toDate);
    }

    #[Computed]
    public function revenueTrend(): array
    {
        return app(ReportService::class)->monthlyRevenue(12);
    }

    public function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}; ?>

<div>
    <div class="flex flex-col gap-6">
        <x-page-header :title="__('Laporan Keuangan')" :subtitle="__('Pemasukan, pengeluaran & laba bersih')" icon="chart-bar">
            <x-slot:actions>
                <flux:button :href="route('reports.pdf', ['from' => $from, 'to' => $to])" icon="arrow-down-tray">PDF</flux:button>
                <flux:button :href="route('reports.excel', ['from' => $from, 'to' => $to])" icon="table-cells">Excel</flux:button>
            </x-slot:actions>
        </x-page-header>

        <flux:card>
            <div class="grid items-end gap-3 md:grid-cols-4">
                <flux:select wire:model="preset" wire:change="applyPreset" :label="__('Periode')">
                    <flux:select.option value="this_month">{{ __('Bulan Ini') }}</flux:select.option>
                    <flux:select.option value="last_month">{{ __('Bulan Lalu') }}</flux:select.option>
                    <flux:select.option value="this_year">{{ __('Tahun Ini') }}</flux:select.option>
                    <flux:select.option value="custom">{{ __('Kustom') }}</flux:select.option>
                </flux:select>
                <flux:input wire:model.live="from" type="date" :label="__('Dari')" />
                <flux:input wire:model.live="to" type="date" :label="__('Sampai')" />
            </div>
        </flux:card>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card :label="__('Total Pendapatan')" :value="$this->rupiah($this->summary['total_income'])" icon="arrow-trending-up" color="emerald" />
            <x-stat-card :label="__('Sewa')" :value="$this->rupiah($this->summary['rent_income'])" icon="banknotes" color="blue" />
            <x-stat-card :label="__('Pengeluaran')" :value="$this->rupiah($this->summary['expenses'])" icon="arrow-trending-down" color="red" />
            <x-stat-card :label="__('Laba Bersih')" :value="$this->rupiah($this->summary['net_profit'])" icon="calculator" :color="$this->summary['net_profit'] >= 0 ? 'emerald' : 'red'" />
        </div>

        <flux:card>
            <flux:heading size="lg" class="mb-4">{{ __('Tren Pendapatan 12 Bulan') }}</flux:heading>
            @php($max = collect($this->revenueTrend)->max('total') ?: 1)
            <div class="flex h-48 items-end gap-2">
                @foreach ($this->revenueTrend as $point)
                    <div class="flex flex-1 flex-col items-center gap-1">
                        <div class="w-full rounded-t bg-emerald-500/80" style="height: {{ max(2, $point['total'] / $max * 100) }}%" title="{{ $this->rupiah($point['total']) }}"></div>
                        <flux:text class="whitespace-nowrap text-[10px] text-zinc-500">{{ $point['label'] }}</flux:text>
                    </div>
                @endforeach
            </div>
        </flux:card>

        <flux:card>
            <flux:heading size="lg" class="mb-3">{{ __('Pengeluaran per Kategori') }}</flux:heading>
            <div class="overflow-x-auto"><flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Kategori') }}</flux:table.column>
                    <flux:table.column>{{ __('Jumlah') }}</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->byCategory as $row)
                        <flux:table.row>
                            <flux:table.cell>{{ $row['category'] }}</flux:table.cell>
                            <flux:table.cell>{{ $this->rupiah($row['total']) }}</flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row><flux:table.cell colspan="2">{{ __('Tidak ada data.') }}</flux:table.cell></flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table></div>
        </flux:card>
    </div>
</div>
