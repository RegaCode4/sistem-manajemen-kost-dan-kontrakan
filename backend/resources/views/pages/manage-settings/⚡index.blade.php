<?php

use App\Models\Setting;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Pengaturan')] class extends Component {
    use WithFileUploads;

    public string $property_name = '';
    public string $property_address = '';
    public $logo = null;

    public string $late_fee_amount = '';
    public bool $late_fee_enabled = true;
    public string $due_day_of_month = '5';

    public string $payment_bank_name = '';
    public string $payment_account_number = '';
    public string $payment_account_holder = '';

    public string $reminder_template_before = '';
    public string $reminder_template_after = '';
    public string $invoice_footer = '';

    public function mount(): void
    {
        $s = Setting::allMerged();
        $this->property_name = $s['property_name'];
        $this->property_address = $s['property_address'];
        $this->late_fee_amount = $s['late_fee_amount'];
        $this->late_fee_enabled = $s['late_fee_enabled'] === '1';
        $this->due_day_of_month = $s['due_day_of_month'];
        $this->payment_bank_name = $s['payment_bank_name'];
        $this->payment_account_number = $s['payment_account_number'];
        $this->payment_account_holder = $s['payment_account_holder'];
        $this->reminder_template_before = $s['reminder_template_before'];
        $this->reminder_template_after = $s['reminder_template_after'];
        $this->invoice_footer = $s['invoice_footer'];
    }

    public function save(): void
    {
        $validated = $this->validate([
            'property_name' => ['required', 'string', 'max:255'],
            'property_address' => ['required', 'string', 'max:500'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'late_fee_amount' => ['required', 'numeric', 'min:0'],
            'due_day_of_month' => ['required', 'integer', 'min:1', 'max:28'],
            'payment_bank_name' => ['required', 'string', 'max:100'],
            'payment_account_number' => ['required', 'string', 'max:50'],
            'payment_account_holder' => ['required', 'string', 'max:100'],
            'reminder_template_before' => ['required', 'string'],
            'reminder_template_after' => ['required', 'string'],
            'invoice_footer' => ['required', 'string'],
        ]);

        foreach ([
            'property_name', 'property_address', 'late_fee_amount', 'due_day_of_month',
            'payment_bank_name', 'payment_account_number', 'payment_account_holder',
            'reminder_template_before', 'reminder_template_after', 'invoice_footer',
        ] as $key) {
            Setting::put($key, (string) $validated[$key]);
        }

        Setting::put('late_fee_enabled', $this->late_fee_enabled ? '1' : '0');

        if ($this->logo) {
            $path = $this->logo->store('logos', 'public');
            Setting::put('property_logo', $path);
        }

        Flux::toast(variant: 'success', text: __('Pengaturan disimpan.'));
    }
}; ?>

<div>
    <div class="mx-auto flex max-w-3xl flex-col gap-6">
        <x-page-header :title="__('Pengaturan')" :subtitle="__('Profil properti, denda, rekening & template')" icon="cog-6-tooth">
            <x-slot:actions>
                <flux:button :href="route('manage-settings.users')" icon="users" wire:navigate>{{ __('Manajemen User') }}</flux:button>
            </x-slot:actions>
        </x-page-header>

        <form wire:submit="save" class="flex flex-col gap-6">
            <flux:card class="flex flex-col gap-4">
                <flux:heading size="lg">{{ __('Profil Properti') }}</flux:heading>
                <flux:input wire:model="property_name" :label="__('Nama Properti')" required />
                <flux:textarea wire:model="property_address" :label="__('Alamat')" rows="2" required />
                <flux:input type="file" wire:model="logo" accept="image/*" :label="__('Logo')" />
                @php($s = \App\Models\Setting::allMerged())
                @if ($s['property_logo'])
                    <img src="{{ Storage::url($s['property_logo']) }}" class="h-16 w-auto" />
                @endif
            </flux:card>

            <flux:card class="flex flex-col gap-4">
                <flux:heading size="lg">{{ __('Denda & Jatuh Tempo') }}</flux:heading>
                <flux:checkbox wire:model="late_fee_enabled" :label="__('Aktifkan denda keterlambatan')" />
                <flux:input wire:model="late_fee_amount" type="number" step="0.01" :label="__('Nominal Denda')" />
                <flux:input wire:model="due_day_of_month" type="number" min="1" max="28" :label="__('Tanggal Jatuh Tempo (hari dalam bulan)')" />
            </flux:card>

            <flux:card class="flex flex-col gap-4">
                <flux:heading size="lg">{{ __('Rekening Pembayaran') }}</flux:heading>
                <flux:input wire:model="payment_bank_name" :label="__('Nama Bank')" />
                <flux:input wire:model="payment_account_number" :label="__('Nomor Rekening')" />
                <flux:input wire:model="payment_account_holder" :label="__('Atas Nama')" />
            </flux:card>

            <flux:card class="flex flex-col gap-4">
                <flux:heading size="lg">{{ __('Template Pesan') }}</flux:heading>
                <flux:text class="text-sm text-zinc-500">{{ __('Variabel: {tenant}, {room}, {amount}, {due_date}') }}</flux:text>
                <flux:textarea wire:model="reminder_template_before" :label="__('Reminder Sebelum Jatuh Tempo (H-3)')" rows="3" />
                <flux:textarea wire:model="reminder_template_after" :label="__('Reminder Setelah Jatuh Tempo (H+1)')" rows="3" />
                <flux:textarea wire:model="invoice_footer" :label="__('Footer Invoice')" rows="2" />
            </flux:card>

            <flux:button type="submit" variant="primary">{{ __('Simpan Pengaturan') }}</flux:button>
        </form>
    </div>
</div>
