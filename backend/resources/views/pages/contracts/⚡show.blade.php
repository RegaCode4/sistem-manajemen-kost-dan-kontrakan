<?php

use App\Models\TenantContract;
use App\Models\TenantRating;
use App\Services\ContractService;
use App\Services\InvoiceService;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Detail Kontrak')] class extends Component {
    public TenantContract $contract;

    public int $renewMonths = 12;

    // Rating form
    public int $payment_score = 5;
    public int $cleanliness_score = 5;
    public int $behavior_score = 5;
    public ?string $rating_notes = null;

    public function mount(TenantContract $contract): void
    {
        $this->contract = $contract->load('room');
    }

    #[Computed]
    public function invoices()
    {
        return $this->contract->invoices()->with('payments')->latest('period_month')->get();
    }

    #[Computed]
    public function ratings()
    {
        return $this->contract->ratings()->latest()->get();
    }

    public function renew(): void
    {
        app(ContractService::class)->renew($this->contract, $this->renewMonths);
        $this->contract->refresh();
        Flux::toast(variant: 'success', text: __('Kontrak diperpanjang.'));
    }

    public function terminate(): void
    {
        app(ContractService::class)->terminate($this->contract);
        $this->contract->refresh();
        Flux::toast(variant: 'success', text: __('Kontrak diakhiri & kamar dikosongkan.'));
    }

    public function generateInvoice(): void
    {
        $invoice = app(InvoiceService::class)->generateForContract($this->contract, now());
        unset($this->invoices);
        Flux::toast(
            variant: $invoice ? 'success' : 'warning',
            text: $invoice ? __('Invoice dibuat.') : __('Invoice bulan ini sudah ada.')
        );
    }

    public function saveRating(): void
    {
        $this->validate([
            'payment_score' => ['required', 'integer', 'min:1', 'max:5'],
            'cleanliness_score' => ['required', 'integer', 'min:1', 'max:5'],
            'behavior_score' => ['required', 'integer', 'min:1', 'max:5'],
            'rating_notes' => ['nullable', 'string'],
        ]);

        TenantRating::create([
            'contract_id' => $this->contract->id,
            'payment_score' => $this->payment_score,
            'cleanliness_score' => $this->cleanliness_score,
            'behavior_score' => $this->behavior_score,
            'notes' => $this->rating_notes,
        ]);

        $this->reset('rating_notes');
        unset($this->ratings);
        Flux::toast(variant: 'success', text: __('Rating disimpan.'));
    }

    public function toggleBlacklist(): void
    {
        $this->contract->update(['is_blacklisted' => ! $this->contract->is_blacklisted]);
        Flux::toast(variant: 'success', text: __('Status blacklist diperbarui.'));
    }

    public function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}; ?>

<div>
    <div class="flex flex-col gap-6">
        <x-page-header :title="$contract->tenant_name" :subtitle="__('Kamar') . ' ' . $contract->room->room_code" icon="user">
            <x-slot:actions>
                <flux:button :href="route('contracts.edit', $contract)" icon="pencil" wire:navigate>{{ __('Edit') }}</flux:button>
                <flux:button :href="route('contracts.index')" variant="ghost" wire:navigate>{{ __('Kembali') }}</flux:button>
            </x-slot:actions>
        </x-page-header>

        <div class="grid gap-6 lg:grid-cols-3">
            <flux:card class="flex flex-col gap-2 lg:col-span-2">
                <div class="grid gap-2 md:grid-cols-2">
                    <flux:text>{{ __('Kamar') }}: <strong>{{ $contract->room->room_code }}</strong></flux:text>
                    <flux:text>{{ __('Telepon') }}: {{ $contract->phone ?? '-' }}</flux:text>
                    <flux:text>{{ __('No. Identitas') }}: {{ $contract->id_number ?? '-' }}</flux:text>
                    <flux:text>{{ __('Kontak Darurat') }}: {{ $contract->emergency_contact ?? '-' }}</flux:text>
                    <flux:text>{{ __('Periode') }}: {{ $contract->contract_start->format('d M Y') }} - {{ $contract->contract_end->format('d M Y') }}</flux:text>
                    <flux:text>{{ __('Sewa') }}: {{ $this->rupiah((float) $contract->monthly_rent) }}</flux:text>
                    <flux:text>{{ __('Deposit') }}: {{ $this->rupiah((float) $contract->deposit_paid) }}</flux:text>
                    <flux:text>{{ __('Status') }}: <flux:badge size="sm">{{ $contract->status }}</flux:badge></flux:text>
                </div>
                @if ($contract->notes)
                    <flux:separator />
                    <flux:text class="text-sm text-zinc-500">{{ $contract->notes }}</flux:text>
                @endif
            </flux:card>

            <flux:card class="flex flex-col gap-3">
                <flux:heading size="lg">{{ __('Aksi') }}</flux:heading>
                <flux:input wire:model="renewMonths" type="number" :label="__('Perpanjang (bulan)')" />
                <flux:button wire:click="renew" icon="arrow-path">{{ __('Perpanjang Kontrak') }}</flux:button>
                <flux:button wire:click="generateInvoice" icon="document-plus">{{ __('Buat Invoice Bulan Ini') }}</flux:button>
                <flux:button wire:click="toggleBlacklist" icon="flag" variant="{{ $contract->is_blacklisted ? 'filled' : 'ghost' }}">
                    {{ $contract->is_blacklisted ? __('Lepas Blacklist') : __('Blacklist') }}
                </flux:button>
                <flux:button wire:click="terminate" wire:confirm="{{ __('Akhiri kontrak ini?') }}" variant="danger" icon="x-circle">{{ __('Akhiri Kontrak') }}</flux:button>
            </flux:card>
        </div>

        <flux:card>
            <flux:heading size="lg" class="mb-3">{{ __('Invoice') }}</flux:heading>
            <div class="overflow-x-auto"><flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('No') }}</flux:table.column>
                    <flux:table.column>{{ __('Periode') }}</flux:table.column>
                    <flux:table.column>{{ __('Jumlah') }}</flux:table.column>
                    <flux:table.column>{{ __('Jatuh Tempo') }}</flux:table.column>
                    <flux:table.column>{{ __('Status') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->invoices as $invoice)
                        <flux:table.row>
                            <flux:table.cell>{{ $invoice->invoice_number }}</flux:table.cell>
                            <flux:table.cell>{{ $invoice->period_month->format('M Y') }}</flux:table.cell>
                            <flux:table.cell>{{ $this->rupiah($invoice->totalDue()) }}</flux:table.cell>
                            <flux:table.cell>{{ $invoice->due_date->format('d M Y') }}</flux:table.cell>
                            <flux:table.cell><flux:badge size="sm">{{ $invoice->status }}</flux:badge></flux:table.cell>
                            <flux:table.cell><flux:button size="xs" :href="route('invoices.show', $invoice)" wire:navigate>{{ __('Lihat') }}</flux:button></flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row><flux:table.cell colspan="6">{{ __('Belum ada invoice.') }}</flux:table.cell></flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table></div>
        </flux:card>

        <div class="grid gap-6 lg:grid-cols-2">
            <flux:card>
                <flux:heading size="lg" class="mb-3">{{ __('Beri Rating') }}</flux:heading>
                <form wire:submit="saveRating" class="flex flex-col gap-3">
                    <flux:input wire:model="payment_score" type="number" min="1" max="5" :label="__('Ketepatan Bayar (1-5)')" />
                    <flux:input wire:model="cleanliness_score" type="number" min="1" max="5" :label="__('Kebersihan (1-5)')" />
                    <flux:input wire:model="behavior_score" type="number" min="1" max="5" :label="__('Perilaku (1-5)')" />
                    <flux:textarea wire:model="rating_notes" :label="__('Catatan')" rows="2" />
                    <flux:button type="submit" variant="primary">{{ __('Simpan Rating') }}</flux:button>
                </form>
            </flux:card>

            <flux:card>
                <flux:heading size="lg" class="mb-3">{{ __('Riwayat Rating') }}</flux:heading>
                <div class="flex flex-col divide-y divide-zinc-100 dark:divide-zinc-700">
                    @forelse ($this->ratings as $rating)
                        <div class="py-2">
                            <flux:text class="font-medium">{{ __('Bayar') }}: {{ $rating->payment_score }} · {{ __('Bersih') }}: {{ $rating->cleanliness_score }} · {{ __('Perilaku') }}: {{ $rating->behavior_score }} (avg {{ $rating->averageScore() }})</flux:text>
                            @if ($rating->notes)<flux:text class="text-sm text-zinc-500">{{ $rating->notes }}</flux:text>@endif
                            <flux:text class="text-xs text-zinc-400">{{ $rating->created_at->format('d M Y') }}</flux:text>
                        </div>
                    @empty
                        <flux:text class="py-2 text-sm text-zinc-500">{{ __('Belum ada rating.') }}</flux:text>
                    @endforelse
                </div>
            </flux:card>
        </div>
    </div>
</div>
