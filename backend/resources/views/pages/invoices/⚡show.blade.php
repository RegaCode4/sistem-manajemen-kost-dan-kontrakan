<?php

use App\Models\Invoice;
use App\Services\PaymentService;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Detail Invoice')] class extends Component {
    use WithFileUploads;

    public Invoice $invoice;

    public string $amount = '';
    public string $paid_at = '';
    public string $method = 'transfer';
    public $proof = null;

    public function mount(Invoice $invoice): void
    {
        $this->invoice = $invoice->load(['contract.room', 'payments.verifier']);
        $this->amount = (string) $invoice->outstanding();
        $this->paid_at = now()->toDateString();
    }

    public function recordPayment(): void
    {
        $validated = $this->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'paid_at' => ['required', 'date'],
            'method' => ['required', 'in:cash,transfer,ewallet'],
            'proof' => ['nullable', 'image', 'max:4096'],
        ]);

        $proofPath = $this->proof ? $this->proof->store('payment-proofs', 'public') : null;

        app(PaymentService::class)->record($this->invoice, [
            'amount' => $validated['amount'],
            'paid_at' => $validated['paid_at'],
            'method' => $validated['method'],
            'proof' => $proofPath,
            'verified_by' => Auth::id(),
        ]);

        $this->invoice->refresh()->load(['payments.verifier']);
        $this->reset('proof');
        $this->amount = (string) $this->invoice->outstanding();
        Flux::toast(variant: 'success', text: __('Pembayaran dicatat.'));
    }

    public function verify(int $paymentId): void
    {
        $payment = $this->invoice->payments()->findOrFail($paymentId);
        app(PaymentService::class)->verify($payment, Auth::user());
        $this->invoice->load(['payments.verifier']);
        Flux::toast(variant: 'success', text: __('Pembayaran diverifikasi.'));
    }

    public function rupiah(float $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}; ?>

<div>
    <div class="flex flex-col gap-6">
        <x-page-header :title="$invoice->invoice_number" :subtitle="$invoice->contract->tenant_name . ' · ' . $invoice->period_month->translatedFormat('F Y')" icon="document-text">
            <x-slot:actions>
                <flux:button :href="route('invoices.pdf', $invoice)" icon="arrow-down-tray">{{ __('Unduh PDF') }}</flux:button>
                <flux:button :href="route('invoices.index')" variant="ghost" wire:navigate>{{ __('Kembali') }}</flux:button>
            </x-slot:actions>
        </x-page-header>

        <div class="grid gap-6 lg:grid-cols-3">
            <flux:card class="flex flex-col gap-2 lg:col-span-2">
                <flux:text>{{ __('Penyewa') }}: <strong>{{ $invoice->contract->tenant_name }}</strong></flux:text>
                <flux:text>{{ __('Kamar') }}: {{ $invoice->contract->room->room_code }}</flux:text>
                <flux:text>{{ __('Periode') }}: {{ $invoice->period_month->format('F Y') }}</flux:text>
                <flux:text>{{ __('Jatuh Tempo') }}: {{ $invoice->due_date->format('d M Y') }}</flux:text>
                <flux:separator />
                <flux:text>{{ __('Sewa') }}: {{ $this->rupiah((float) $invoice->amount) }}</flux:text>
                <flux:text>{{ __('Denda') }}: {{ $this->rupiah((float) $invoice->late_fee) }}</flux:text>
                <flux:heading size="lg">{{ __('Total') }}: {{ $this->rupiah($invoice->totalDue()) }}</flux:heading>
                <flux:text class="text-emerald-600">{{ __('Terbayar') }}: {{ $this->rupiah($invoice->totalPaid()) }}</flux:text>
                <flux:text class="text-red-600">{{ __('Sisa') }}: {{ $this->rupiah($invoice->outstanding()) }}</flux:text>
                <flux:badge>{{ $invoice->status }}</flux:badge>
            </flux:card>

            <flux:card class="flex flex-col gap-3">
                <flux:heading size="lg">{{ __('Catat Pembayaran') }}</flux:heading>
                <form wire:submit="recordPayment" class="flex flex-col gap-3">
                    <flux:input wire:model="amount" type="number" step="0.01" :label="__('Jumlah')" required />
                    <flux:input wire:model="paid_at" type="date" :label="__('Tanggal Bayar')" required />
                    <flux:select wire:model="method" :label="__('Metode')">
                        <flux:select.option value="cash">{{ __('Tunai') }}</flux:select.option>
                        <flux:select.option value="transfer">{{ __('Transfer') }}</flux:select.option>
                        <flux:select.option value="ewallet">{{ __('E-Wallet') }}</flux:select.option>
                    </flux:select>
                    <flux:input type="file" wire:model="proof" accept="image/*" :label="__('Bukti (opsional)')" />
                    <flux:button type="submit" variant="primary">{{ __('Simpan Pembayaran') }}</flux:button>
                </form>
            </flux:card>
        </div>

        <flux:card>
            <flux:heading size="lg" class="mb-3">{{ __('Riwayat Pembayaran') }}</flux:heading>
            <div class="overflow-x-auto"><flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Tanggal') }}</flux:table.column>
                    <flux:table.column>{{ __('Jumlah') }}</flux:table.column>
                    <flux:table.column>{{ __('Metode') }}</flux:table.column>
                    <flux:table.column>{{ __('Bukti') }}</flux:table.column>
                    <flux:table.column>{{ __('Verifikasi') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($invoice->payments as $payment)
                        <flux:table.row>
                            <flux:table.cell>{{ $payment->paid_at->format('d M Y') }}</flux:table.cell>
                            <flux:table.cell>{{ $this->rupiah((float) $payment->amount) }}</flux:table.cell>
                            <flux:table.cell>{{ $payment->method }}</flux:table.cell>
                            <flux:table.cell>
                                @if ($payment->proof)<a href="{{ Storage::url($payment->proof) }}" target="_blank" class="text-blue-500 underline">{{ __('Lihat') }}</a>@else - @endif
                            </flux:table.cell>
                            <flux:table.cell>
                                @if ($payment->isVerified())
                                    <flux:badge size="sm" color="green">{{ $payment->verifier?->name ?? __('Terverifikasi') }}</flux:badge>
                                @else
                                    <flux:badge size="sm" color="zinc">{{ __('Belum') }}</flux:badge>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>
                                @unless ($payment->isVerified())
                                    <flux:button size="xs" wire:click="verify({{ $payment->id }})">{{ __('Verifikasi') }}</flux:button>
                                @endunless
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row><flux:table.cell colspan="6">{{ __('Belum ada pembayaran.') }}</flux:table.cell></flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table></div>
        </flux:card>
    </div>
</div>
