<?php

use App\Models\Payment;
use App\Services\PaymentService;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Pembayaran')] class extends Component {
    use WithPagination;

    #[Url]
    public string $verified = '';

    public function updating(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function payments()
    {
        return Payment::query()
            ->with(['invoice.contract.room', 'verifier'])
            ->when($this->verified === 'yes', fn ($q) => $q->whereNotNull('verified_by'))
            ->when($this->verified === 'no', fn ($q) => $q->whereNull('verified_by'))
            ->latest('paid_at')
            ->paginate(20);
    }

    public function verify(int $id): void
    {
        $payment = Payment::findOrFail($id);
        app(PaymentService::class)->verify($payment, Auth::user());
        unset($this->payments);
        Flux::toast(variant: 'success', text: __('Pembayaran diverifikasi.'));
    }

    public function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}; ?>

<div>
    <div class="flex flex-col gap-6">
        <x-page-header :title="__('Pembayaran')" :subtitle="__('Catatan & verifikasi pembayaran')" icon="banknotes" />

        <flux:card>
            <flux:select wire:model.live="verified" class="max-w-xs">
                <flux:select.option value="">{{ __('Semua') }}</flux:select.option>
                <flux:select.option value="yes">{{ __('Terverifikasi') }}</flux:select.option>
                <flux:select.option value="no">{{ __('Belum Verifikasi') }}</flux:select.option>
            </flux:select>
        </flux:card>

        <flux:card>
            <div class="overflow-x-auto"><flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Tanggal') }}</flux:table.column>
                    <flux:table.column>{{ __('Penyewa') }}</flux:table.column>
                    <flux:table.column>{{ __('Invoice') }}</flux:table.column>
                    <flux:table.column>{{ __('Jumlah') }}</flux:table.column>
                    <flux:table.column>{{ __('Metode') }}</flux:table.column>
                    <flux:table.column>{{ __('Verifikasi') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->payments as $payment)
                        <flux:table.row>
                            <flux:table.cell>{{ $payment->paid_at->format('d M Y') }}</flux:table.cell>
                            <flux:table.cell>{{ optional($payment->invoice?->contract)->tenant_name ?? '-' }}</flux:table.cell>
                            <flux:table.cell>{{ $payment->invoice?->invoice_number ?? '-' }}</flux:table.cell>
                            <flux:table.cell>{{ $this->rupiah((float) $payment->amount) }}</flux:table.cell>
                            <flux:table.cell>{{ $payment->method }}</flux:table.cell>
                            <flux:table.cell>
                                @if ($payment->isVerified())
                                    <flux:badge size="sm" color="green">{{ $payment->verifier?->name }}</flux:badge>
                                @else
                                    <flux:badge size="sm" color="zinc">{{ __('Belum') }}</flux:badge>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>
                                <div class="flex gap-1">
                                    @unless ($payment->isVerified())
                                        <flux:button size="xs" wire:click="verify({{ $payment->id }})">{{ __('Verifikasi') }}</flux:button>
                                    @endunless
                                    @if ($payment->invoice)
                                        <flux:button size="xs" :href="route('invoices.show', $payment->invoice)" wire:navigate>{{ __('Invoice') }}</flux:button>
                                    @endif
                                </div>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row><flux:table.cell colspan="7">
                            <div class="flex flex-col items-center gap-2 py-8 text-center">
                                <flux:icon name="banknotes" variant="outline" class="size-8 text-zinc-300 dark:text-zinc-600" />
                                <flux:text class="text-sm text-zinc-500">{{ __('Belum ada pembayaran.') }}</flux:text>
                            </div>
                        </flux:table.cell></flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table></div>
        </flux:card>

        <div>{{ $this->payments->links() }}</div>
    </div>
</div>
