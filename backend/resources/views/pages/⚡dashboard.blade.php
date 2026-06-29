<?php

use App\Models\BookingRequest;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\RentalRoom;
use App\Models\TenantContract;
use App\Services\ReportService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dashboard')] class extends Component {
    public string $range = '6M';

    public function setRange(string $range): void
    {
        $this->range = in_array($range, ['14D', '1M', '3M', '6M'], true) ? $range : '6M';
    }

    #[Computed]
    public function stats(): array
    {
        $total = RentalRoom::query()->count();
        $occupied = RentalRoom::query()->where('status', RentalRoom::STATUS_OCCUPIED)->count();
        $available = RentalRoom::query()->where('status', RentalRoom::STATUS_AVAILABLE)->count();
        $maintenance = RentalRoom::query()->where('status', RentalRoom::STATUS_MAINTENANCE)->count();

        return [
            'total' => $total,
            'occupied' => $occupied,
            'available' => $available,
            'maintenance' => $maintenance,
            'occupancy_rate' => app(ReportService::class)->occupancyRate(),
        ];
    }

    #[Computed]
    public function revenue(): array
    {
        $thisMonth = (float) Payment::query()
            ->whereBetween('paid_at', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('amount');

        $lastMonth = (float) Payment::query()
            ->whereBetween('paid_at', [now()->subMonth()->startOfMonth()->toDateString(), now()->subMonth()->endOfMonth()->toDateString()])
            ->sum('amount');

        $delta = $lastMonth > 0 ? round(($thisMonth - $lastMonth) / $lastMonth * 100, 1) : null;

        return ['this_month' => $thisMonth, 'last_month' => $lastMonth, 'delta' => $delta];
    }

    #[Computed]
    public function overdueCount(): int
    {
        return TenantContract::query()
            ->where('payment_status', TenantContract::PAYMENT_OVERDUE)
            ->count();
    }

    #[Computed]
    public function chart(): array
    {
        return app(ReportService::class)->monthlyRevenue(12);
    }

    #[Computed]
    public function upcomingDue()
    {
        return Invoice::query()
            ->with('contract.room')
            ->whereIn('status', [Invoice::STATUS_UNPAID, Invoice::STATUS_PARTIAL, Invoice::STATUS_OVERDUE])
            ->whereBetween('due_date', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->orderBy('due_date')
            ->take(10)
            ->get();
    }

    #[Computed]
    public function recentPayments()
    {
        return Payment::query()
            ->with('invoice.contract')
            ->latest('paid_at')
            ->take(6)
            ->get();
    }

    #[Computed]
    public function recentBookings()
    {
        return BookingRequest::query()
            ->with('room')
            ->latest()
            ->take(6)
            ->get();
    }

    /**
     * Revenue series for the big bar chart, respecting the selected range.
     *
     * @return array<int, array{label: string, total: float}>
     */
    #[Computed]
    public function revenueSeries(): array
    {
        return match ($this->range) {
            '14D' => $this->dailyRevenue(14),
            '1M' => $this->dailyRevenue(30),
            '3M' => app(ReportService::class)->monthlyRevenue(3),
            default => app(ReportService::class)->monthlyRevenue(6),
        };
    }

    /**
     * @return array<int, array{label: string, total: float}>
     */
    private function dailyRevenue(int $days): array
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $rows = Payment::query()
            ->selectRaw('DATE(paid_at) as d, SUM(amount) as total')
            ->where('paid_at', '>=', $start->toDateString())
            ->groupBy('d')
            ->pluck('total', 'd');

        $out = [];
        for ($i = 0; $i < $days; $i++) {
            $day = $start->copy()->addDays($i);
            $out[] = [
                'label' => $day->format('d/m'),
                'total' => (float) ($rows[$day->toDateString()] ?? 0),
            ];
        }

        return $out;
    }

    /**
     * KPI sparkline series (last 7 months of revenue, used as a mini trend).
     *
     * @return array<int, float>
     */
    #[Computed]
    public function revenueSparkline(): array
    {
        return array_map(fn ($p) => $p['total'], app(ReportService::class)->monthlyRevenue(7));
    }

    /**
     * @return array<int, float>
     */
    #[Computed]
    public function bookingSparkline(): array
    {
        $start = now()->subDays(6)->startOfDay();

        $rows = BookingRequest::query()
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->where('created_at', '>=', $start->toDateString())
            ->groupBy('d')
            ->pluck('c', 'd');

        $out = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $start->copy()->addDays($i);
            $out[] = (float) ($rows[$day->toDateString()] ?? 0);
        }

        return $out;
    }

    /**
     * Room status breakdown for the donut chart.
     *
     * @return array<int, array{label: string, value: int, count: int, color: string}>
     */
    #[Computed]
    public function statusBreakdown(): array
    {
        $s = $this->stats;

        return [
            ['label' => __('Terisi'), 'value' => $s['occupied'], 'count' => $s['occupied'], 'color' => '#0f766e'],
            ['label' => __('Kosong'), 'value' => $s['available'], 'count' => $s['available'], 'color' => '#22c55e'],
            ['label' => __('Maintenance'), 'value' => $s['maintenance'], 'count' => $s['maintenance'], 'color' => '#f59e0b'],
        ];
    }

    /**
     * Booking pipeline funnel.
     *
     * @return array<int, array{label: string, count: int}>
     */
    #[Computed]
    public function bookingFunnel(): array
    {
        $counts = BookingRequest::query()
            ->selectRaw('status, COUNT(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status');

        return [
            ['label' => __('Baru'), 'count' => (int) ($counts[BookingRequest::STATUS_NEW] ?? 0)],
            ['label' => __('Dihubungi'), 'count' => (int) ($counts[BookingRequest::STATUS_CONTACTED] ?? 0)],
            ['label' => __('Disetujui'), 'count' => (int) ($counts[BookingRequest::STATUS_APPROVED] ?? 0)],
        ];
    }

    #[Computed]
    public function deposits(): float
    {
        return (float) TenantContract::query()
            ->where('status', TenantContract::STATUS_ACTIVE)
            ->sum('deposit_paid');
    }

    public function user(): \App\Models\User
    {
        return Auth::user();
    }

    public function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }

    public function rupiahShort(float $value): string
    {
        if ($value >= 1_000_000_000) {
            return 'Rp '.rtrim(rtrim(number_format($value / 1_000_000_000, 1, ',', '.'), '0'), ',').' M';
        }
        if ($value >= 1_000_000) {
            return 'Rp '.rtrim(rtrim(number_format($value / 1_000_000, 1, ',', '.'), '0'), ',').' jt';
        }
        if ($value >= 1_000) {
            return 'Rp '.round($value / 1_000).' rb';
        }

        return 'Rp '.number_format($value, 0, ',', '.');
    }
}; ?>

<div>
    <div class="flex flex-col gap-5">
        {{-- Welcome header --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <flux:heading size="xl" class="tracking-tight">{{ __('Selamat datang, :name!', ['name' => str($this->user()->name)->before(' ')]) }}</flux:heading>
                <flux:text class="text-sm text-zinc-500">{{ __('Ringkasan operasional · :date', ['date' => now()->translatedFormat('l, d F Y')]) }}</flux:text>
            </div>
            <flux:button :href="route('rooms.create')" icon="plus" variant="primary" wire:navigate>{{ __('Tambah Kamar') }}</flux:button>
        </div>

        {{-- KPI row with sparklines --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <flux:card class="flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <flux:text class="text-sm font-medium text-zinc-500">{{ __('Pendapatan Bulan Ini') }}</flux:text>
                    @if ($this->revenue['delta'] !== null)
                        <flux:badge size="sm" :color="$this->revenue['delta'] >= 0 ? 'emerald' : 'red'" :icon="$this->revenue['delta'] >= 0 ? 'arrow-trending-up' : 'arrow-trending-down'">{{ abs($this->revenue['delta']) }}%</flux:badge>
                    @endif
                </div>
                <flux:heading size="xl" class="tabular-nums tracking-tight">{{ $this->rupiah($this->revenue['this_month']) }}</flux:heading>
                <x-sparkline :data="$this->revenueSparkline" color="teal" />
                <flux:text class="text-xs text-zinc-400">{{ __('vs :v bulan lalu', ['v' => $this->rupiahShort($this->revenue['last_month'])]) }}</flux:text>
            </flux:card>

            <flux:card class="flex flex-col gap-3">
                <flux:text class="text-sm font-medium text-zinc-500">{{ __('Tingkat Hunian') }}</flux:text>
                <flux:heading size="xl" class="tabular-nums tracking-tight">{{ $this->stats['occupancy_rate'] }}%</flux:heading>
                <x-sparkline :data="[$this->stats['available'], $this->stats['maintenance'], $this->stats['occupied']]" color="blue" />
                <flux:text class="text-xs text-zinc-400">{{ __(':o dari :t kamar terisi', ['o' => $this->stats['occupied'], 't' => $this->stats['total']]) }}</flux:text>
            </flux:card>

            <flux:card class="flex flex-col gap-3">
                <flux:text class="text-sm font-medium text-zinc-500">{{ __('Pengajuan Sewa (7 hari)') }}</flux:text>
                <flux:heading size="xl" class="tabular-nums tracking-tight">{{ array_sum($this->bookingSparkline) }}</flux:heading>
                <x-sparkline :data="$this->bookingSparkline" color="amber" />
                <flux:text class="text-xs text-zinc-400">{{ __('Calon penyewa masuk') }}</flux:text>
            </flux:card>

            <flux:card class="flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <flux:text class="text-sm font-medium text-zinc-500">{{ __('Kontrak Tunggakan') }}</flux:text>
                    <flux:badge size="sm" :color="$this->overdueCount > 0 ? 'red' : 'emerald'">{{ $this->overdueCount > 0 ? __('Perlu aksi') : __('Lancar') }}</flux:badge>
                </div>
                <flux:heading size="xl" class="tabular-nums tracking-tight">{{ $this->overdueCount }}</flux:heading>
                <x-sparkline :data="[1, 2, 1, 3, 2, $this->overdueCount]" :color="$this->overdueCount > 0 ? 'red' : 'emerald'" />
                <flux:text class="text-xs text-zinc-400">{{ __('Deposit tersimpan :v', ['v' => $this->rupiahShort($this->deposits)]) }}</flux:text>
            </flux:card>
        </div>

        {{-- Big revenue chart with range toggle + secondary deposit panel --}}
        <div class="grid gap-4 lg:grid-cols-3">
            <flux:card class="lg:col-span-2">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <flux:heading size="lg" class="tabular-nums">{{ $this->rupiahShort(collect($this->revenueSeries)->sum('total')) }}</flux:heading>
                        <flux:text class="text-sm text-zinc-500">{{ __('Total pendapatan terverifikasi') }}</flux:text>
                    </div>
                    <flux:button.group>
                        @foreach (['14D', '1M', '3M', '6M'] as $r)
                            <flux:button size="xs" wire:click="setRange('{{ $r }}')" :variant="$range === $r ? 'primary' : 'ghost'">{{ $r }}</flux:button>
                        @endforeach
                    </flux:button.group>
                </div>

                @php($series = $this->revenueSeries)
                @php($max = collect($series)->max('total') ?: 1)
                @if (collect($series)->sum('total') > 0)
                    <div class="relative h-60 pt-4">
                        <div class="absolute inset-x-0 top-4 bottom-6 flex flex-col justify-between" aria-hidden="true">
                            @foreach (range(0, 3) as $i)
                                <div class="border-t border-dashed border-zinc-100 dark:border-zinc-700/50"></div>
                            @endforeach
                        </div>
                        <div class="relative flex h-full items-end gap-1.5">
                            @foreach ($series as $point)
                                <div class="group/bar flex flex-1 flex-col items-center gap-1.5">
                                    <div class="relative flex w-full flex-1 items-end">
                                        <div class="w-full rounded-t bg-gradient-to-t from-teal-600 to-teal-400 transition-all duration-200 group-hover/bar:from-teal-500 group-hover/bar:to-teal-300"
                                            style="height: {{ max(3, $point['total'] / $max * 100) }}%">
                                            <span class="pointer-events-none absolute -top-7 left-1/2 z-10 -translate-x-1/2 whitespace-nowrap rounded bg-zinc-900 px-1.5 py-0.5 text-[10px] font-medium text-white opacity-0 transition-opacity group-hover/bar:opacity-100 dark:bg-zinc-700">{{ $this->rupiah($point['total']) }}</span>
                                        </div>
                                    </div>
                                    @if (count($series) <= 14 || $loop->index % 3 === 0)
                                        <flux:text class="whitespace-nowrap text-[10px] tabular-nums text-zinc-400">{{ $point['label'] }}</flux:text>
                                    @else
                                        <span class="text-[10px]">&nbsp;</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <x-empty-state icon="chart-bar" :title="__('Belum ada pendapatan')" :message="__('Grafik akan muncul setelah ada pembayaran tercatat.')" />
                @endif
            </flux:card>

            <flux:card class="flex flex-col">
                <flux:heading size="lg" class="mb-1">{{ __('Distribusi Kamar') }}</flux:heading>
                <flux:text class="mb-4 text-sm text-zinc-500">{{ __('Status seluruh kamar') }}</flux:text>
                <div class="flex flex-1 items-center">
                    <x-donut-chart class="w-full" :segments="$this->statusBreakdown" :total="$this->stats['total']" :center-value="$this->stats['total']" :center-label="__('Kamar')" />
                </div>
            </flux:card>
        </div>

        {{-- Funnel + upcoming due + quick actions --}}
        <div class="grid gap-4 lg:grid-cols-3">
            <flux:card>
                <flux:heading size="lg" class="mb-1">{{ __('Pipeline Pengajuan') }}</flux:heading>
                <flux:text class="mb-4 text-sm text-zinc-500">{{ __('Status seluruh pengajuan sewa') }}</flux:text>
                @php($funnelMax = collect($this->bookingFunnel)->max('count') ?: 1)
                <div class="flex flex-col gap-3">
                    @foreach ($this->bookingFunnel as $stage)
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-zinc-600 dark:text-zinc-300">{{ $stage['label'] }}</span>
                                <span class="font-medium tabular-nums">{{ $stage['count'] }}</span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-700/60">
                                <div class="h-full rounded-full bg-gradient-to-r from-teal-500 to-teal-400" style="width: {{ max(3, $stage['count'] / $funnelMax * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </flux:card>

            <flux:card>
                <div class="mb-4 flex items-center gap-2">
                    <flux:icon name="calendar-days" variant="mini" class="text-amber-500" />
                    <flux:heading size="lg">{{ __('Jatuh Tempo 7 Hari') }}</flux:heading>
                </div>
                <div class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-700">
                    @forelse ($this->upcomingDue->take(5) as $invoice)
                        <a href="{{ route('invoices.show', $invoice) }}" wire:navigate class="-mx-2 flex items-center justify-between rounded-lg px-2 py-2.5 transition-colors hover:bg-zinc-50 dark:hover:bg-zinc-700/40">
                            <div class="flex min-w-0 items-center gap-3">
                                <flux:avatar size="sm" :name="$invoice->contract->tenant_name" />
                                <div class="min-w-0">
                                    <flux:text class="truncate font-medium">{{ $invoice->contract->tenant_name }}</flux:text>
                                    <flux:text class="text-xs text-zinc-500">{{ $invoice->contract->room->room_code }} · {{ $invoice->due_date->translatedFormat('d M') }}</flux:text>
                                </div>
                            </div>
                            <flux:badge size="sm" :color="$invoice->due_date->isPast() ? 'red' : 'amber'" class="tabular-nums">{{ $this->rupiahShort($invoice->totalDue()) }}</flux:badge>
                        </a>
                    @empty
                        <x-empty-state icon="check-circle" :title="__('Tidak ada jatuh tempo')" :message="__('Aman dalam 7 hari ke depan.')" />
                    @endforelse
                </div>
            </flux:card>

            <flux:card>
                <flux:heading size="lg" class="mb-4">{{ __('Aksi Cepat') }}</flux:heading>
                <div class="flex flex-col gap-2">
                    <flux:button :href="route('contracts.create')" icon="user-plus" class="justify-start" wire:navigate>{{ __('Tambah Kontrak Penyewa') }}</flux:button>
                    <flux:button :href="route('invoices.index')" icon="document-plus" class="justify-start" wire:navigate>{{ __('Kelola Invoice') }}</flux:button>
                    <flux:button :href="route('bookings.index')" icon="inbox-arrow-down" class="justify-start" wire:navigate>{{ __('Tinjau Pengajuan Sewa') }}</flux:button>
                    <flux:button :href="route('reports.index')" icon="chart-bar" class="justify-start" wire:navigate>{{ __('Lihat Laporan Keuangan') }}</flux:button>
                </div>
            </flux:card>
        </div>

        {{-- Recent activity --}}
        <flux:card>
            <div class="mb-4 flex items-center gap-2">
                <flux:icon name="clock" variant="mini" class="text-teal-500" />
                <flux:heading size="lg">{{ __('Aktivitas Terbaru') }}</flux:heading>
            </div>
            <div class="grid gap-x-8 gap-y-1 sm:grid-cols-2">
                @forelse ($this->recentPayments as $payment)
                    <div class="flex items-center gap-3 py-2.5">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">
                            <flux:icon name="banknotes" variant="mini" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <flux:text class="truncate text-sm"><span class="font-medium">{{ __('Pembayaran') }} {{ $this->rupiah((float) $payment->amount) }}</span> — {{ optional($payment->invoice?->contract)->tenant_name ?? '-' }}</flux:text>
                            <flux:text class="text-xs text-zinc-400">{{ $payment->paid_at->translatedFormat('d M Y') }}</flux:text>
                        </div>
                    </div>
                @empty
                @endforelse
                @foreach ($this->recentBookings as $booking)
                    <div class="flex items-center gap-3 py-2.5">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                            <flux:icon name="inbox-arrow-down" variant="mini" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <flux:text class="truncate text-sm"><span class="font-medium">{{ __('Pengajuan sewa') }}</span> — {{ $booking->full_name }} · {{ $booking->room->room_code }}</flux:text>
                            <flux:text class="text-xs text-zinc-400">{{ $booking->created_at->translatedFormat('d M Y') }}</flux:text>
                        </div>
                    </div>
                @endforeach
                @if ($this->recentPayments->isEmpty() && $this->recentBookings->isEmpty())
                    <div class="sm:col-span-2">
                        <x-empty-state icon="clock" :title="__('Belum ada aktivitas')" :message="__('Pembayaran dan pengajuan terbaru akan tampil di sini.')" />
                    </div>
                @endif
            </div>
        </flux:card>
    </div>
</div>
