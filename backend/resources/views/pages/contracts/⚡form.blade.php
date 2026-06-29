<?php

use App\Models\RentalRoom;
use App\Models\TenantContract;
use App\Services\ContractService;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Form Kontrak')] class extends Component {
    use WithFileUploads;

    public ?TenantContract $contract = null;

    public ?int $room_id = null;
    public string $tenant_name = '';
    public ?string $id_number = null;
    public ?string $phone = null;
    public ?string $emergency_contact = null;
    public string $contract_start = '';
    public string $contract_end = '';
    public string $monthly_rent = '';
    public string $deposit_paid = '0';
    public ?string $notes = null;
    public bool $is_blacklisted = false;

    public $idDocument = null;

    public function mount(?TenantContract $contract = null): void
    {
        if ($contract?->exists) {
            $this->contract = $contract;
            $this->room_id = $contract->room_id;
            $this->tenant_name = $contract->tenant_name;
            $this->id_number = $contract->id_number;
            $this->phone = $contract->phone;
            $this->emergency_contact = $contract->emergency_contact;
            $this->contract_start = $contract->contract_start->toDateString();
            $this->contract_end = $contract->contract_end->toDateString();
            $this->monthly_rent = (string) $contract->monthly_rent;
            $this->deposit_paid = (string) $contract->deposit_paid;
            $this->notes = $contract->notes;
            $this->is_blacklisted = $contract->is_blacklisted;
        } else {
            $this->contract_start = now()->toDateString();
            $this->contract_end = now()->addYear()->toDateString();
        }
    }

    #[Computed]
    public function rooms()
    {
        return RentalRoom::query()
            ->when($this->contract === null, fn ($q) => $q->where('status', '!=', RentalRoom::STATUS_OCCUPIED))
            ->orderBy('room_code')
            ->get();
    }

    protected function rules(): array
    {
        return [
            'room_id' => ['required', 'exists:rental_rooms,id'],
            'tenant_name' => ['required', 'string', 'max:255'],
            'id_number' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
            'contract_start' => ['required', 'date'],
            'contract_end' => ['required', 'date', 'after:contract_start'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'deposit_paid' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'is_blacklisted' => ['boolean'],
            'idDocument' => ['nullable', 'file', 'max:4096'],
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        $data = collect($validated)->except('idDocument')->all();

        if ($this->idDocument) {
            $data['id_document'] = $this->idDocument->store('id-documents', 'public');
        }

        if ($this->contract) {
            $this->contract->update($data);
        } else {
            $this->contract = app(ContractService::class)->create($data);
        }

        Flux::toast(variant: 'success', text: __('Kontrak disimpan.'));

        return $this->redirect(route('contracts.show', $this->contract), navigate: true);
    }
}; ?>

<div>
    <div class="mx-auto flex max-w-3xl flex-col gap-6">
        <x-page-header :title="$contract ? __('Edit Kontrak') : __('Tambah Kontrak')" :subtitle="__('Data penyewa, periode sewa & deposit')" icon="user" />

        <form wire:submit="save" class="flex flex-col gap-6">
            <flux:card class="flex flex-col gap-4">
                <flux:select wire:model="room_id" :label="__('Kamar')" :placeholder="__('Pilih kamar')">
                    @foreach ($this->rooms as $room)
                        <flux:select.option value="{{ $room->id }}">{{ $room->room_code }} — {{ $room->type }} ({{ $room->status }})</flux:select.option>
                    @endforeach
                </flux:select>

                <div class="grid gap-4 md:grid-cols-2">
                    <flux:input wire:model="tenant_name" :label="__('Nama Penyewa')" required />
                    <flux:input wire:model="id_number" :label="__('No. KTP / Identitas')" />
                    <flux:input wire:model="phone" :label="__('No. HP')" />
                    <flux:input wire:model="emergency_contact" :label="__('Kontak Darurat')" />
                    <flux:input wire:model="contract_start" type="date" :label="__('Mulai Kontrak')" required />
                    <flux:input wire:model="contract_end" type="date" :label="__('Akhir Kontrak')" required />
                    <flux:input wire:model="monthly_rent" type="number" step="0.01" :label="__('Sewa / Bulan')" required />
                    <flux:input wire:model="deposit_paid" type="number" step="0.01" :label="__('Deposit Dibayar')" required />
                </div>

                <flux:input type="file" wire:model="idDocument" accept="image/*,application/pdf" :label="__('Upload Dokumen Identitas')" />
                @if ($contract?->id_document)
                    <flux:text class="text-sm"><a href="{{ Storage::url($contract->id_document) }}" target="_blank" class="text-blue-500 underline">{{ __('Lihat dokumen tersimpan') }}</a></flux:text>
                @endif

                <flux:textarea wire:model="notes" :label="__('Catatan')" rows="2" />
                <flux:checkbox wire:model="is_blacklisted" :label="__('Tandai penyewa bermasalah (blacklist internal)')" />
            </flux:card>

            <div class="flex gap-3">
                <flux:button type="submit" variant="primary">{{ __('Simpan') }}</flux:button>
                <flux:button :href="route('contracts.index')" variant="ghost" wire:navigate>{{ __('Batal') }}</flux:button>
            </div>
        </form>
    </div>
</div>
