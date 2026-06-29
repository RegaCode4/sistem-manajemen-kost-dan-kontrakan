<?php

use App\Models\BookingRequest;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Pengajuan Sewa')] class extends Component {
    use WithPagination;

    #[Url]
    public string $status = '';

    public function updating(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function bookings()
    {
        return BookingRequest::query()
            ->with('room')
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->latest()
            ->paginate(15);
    }

    public function setStatus(int $id, string $status): void
    {
        BookingRequest::findOrFail($id)->update(['status' => $status]);
        unset($this->bookings);
        Flux::toast(variant: 'success', text: __('Status pengajuan diperbarui.'));
    }

    public function delete(int $id): void
    {
        BookingRequest::findOrFail($id)->delete();
        unset($this->bookings);
        Flux::toast(variant: 'success', text: __('Pengajuan dihapus.'));
    }
}; ?>

<div>
    <div class="flex flex-col gap-6">
        <x-page-header :title="__('Pengajuan Sewa')" :subtitle="__('Pengajuan sewa dari landing page')" icon="inbox-arrow-down" />

        <flux:card>
            <flux:select wire:model.live="status" class="max-w-xs">
                <flux:select.option value="">{{ __('Semua Status') }}</flux:select.option>
                <flux:select.option value="new">{{ __('Baru') }}</flux:select.option>
                <flux:select.option value="contacted">{{ __('Dihubungi') }}</flux:select.option>
                <flux:select.option value="approved">{{ __('Disetujui') }}</flux:select.option>
                <flux:select.option value="rejected">{{ __('Ditolak') }}</flux:select.option>
            </flux:select>
        </flux:card>

        <flux:card>
            <div class="overflow-x-auto"><flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Nama') }}</flux:table.column>
                    <flux:table.column>{{ __('Kontak') }}</flux:table.column>
                    <flux:table.column>{{ __('Kamar') }}</flux:table.column>
                    <flux:table.column>{{ __('Mulai') }}</flux:table.column>
                    <flux:table.column>{{ __('Status') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($this->bookings as $booking)
                        <flux:table.row>
                            <flux:table.cell>
                                <div>{{ $booking->full_name }}</div>
                                @if ($booking->message)<flux:text class="text-xs text-zinc-500">{{ Str::limit($booking->message, 50) }}</flux:text>@endif
                            </flux:table.cell>
                            <flux:table.cell>
                                <div>{{ $booking->phone }}</div>
                                <flux:text class="text-xs text-zinc-500">{{ $booking->email }}</flux:text>
                            </flux:table.cell>
                            <flux:table.cell>{{ $booking->room->room_code }}</flux:table.cell>
                            <flux:table.cell>{{ $booking->preferred_start?->format('d M Y') ?? '-' }}</flux:table.cell>
                            <flux:table.cell>
                                @php($bc = ['new' => 'blue', 'contacted' => 'amber', 'approved' => 'green', 'rejected' => 'red'][$booking->status])
                                <flux:badge size="sm" :color="$bc">{{ $booking->status }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:dropdown>
                                    <flux:button size="xs" icon="ellipsis-horizontal" />
                                    <flux:menu>
                                        <flux:menu.item wire:click="setStatus({{ $booking->id }}, 'contacted')">{{ __('Tandai Dihubungi') }}</flux:menu.item>
                                        <flux:menu.item wire:click="setStatus({{ $booking->id }}, 'approved')">{{ __('Setujui') }}</flux:menu.item>
                                        <flux:menu.item wire:click="setStatus({{ $booking->id }}, 'rejected')">{{ __('Tolak') }}</flux:menu.item>
                                        <flux:menu.separator />
                                        <flux:menu.item :href="route('contracts.create')" wire:navigate>{{ __('Buat Kontrak') }}</flux:menu.item>
                                        <flux:menu.item variant="danger" wire:click="delete({{ $booking->id }})" wire:confirm="{{ __('Hapus?') }}">{{ __('Hapus') }}</flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row><flux:table.cell colspan="6">
                            <div class="flex flex-col items-center gap-2 py-8 text-center">
                                <flux:icon name="inbox-arrow-down" variant="outline" class="size-8 text-zinc-300 dark:text-zinc-600" />
                                <flux:text class="text-sm text-zinc-500">{{ __('Belum ada pengajuan.') }}</flux:text>
                            </div>
                        </flux:table.cell></flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table></div>
        </flux:card>

        <div>{{ $this->bookings->links() }}</div>
    </div>
</div>
