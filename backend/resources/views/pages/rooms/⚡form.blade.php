<?php

use App\Models\Facility;
use App\Models\RentalRoom;
use App\Services\RoomService;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Form Kamar')] class extends Component {
    use WithFileUploads;

    public ?RentalRoom $room = null;

    public string $room_code = '';
    public string $type = 'Standard';
    public int $floor = 1;
    public string $monthly_price = '';
    public string $facilities = '';
    public int $max_occupants = 1;
    public ?string $area_m2 = null;
    public string $status = 'available';
    public bool $is_featured = false;

    /** @var array<int> */
    public array $selectedFacilities = [];

    /** @var array<\Livewire\Features\SupportFileUploads\TemporaryUploadedFile> */
    public array $newPhotos = [];

    public function mount(?RentalRoom $room = null): void
    {
        if ($room?->exists) {
            $this->room = $room;
            $this->room_code = $room->room_code;
            $this->type = $room->type;
            $this->floor = $room->floor;
            $this->monthly_price = (string) $room->monthly_price;
            $this->facilities = (string) $room->facilities;
            $this->max_occupants = $room->max_occupants;
            $this->area_m2 = $room->area_m2 !== null ? (string) $room->area_m2 : null;
            $this->status = $room->status;
            $this->is_featured = $room->is_featured;
            $this->selectedFacilities = $room->facilityList()->pluck('facilities.id')->all();
        }
    }

    #[Computed]
    public function allFacilities()
    {
        return Facility::query()->orderBy('name')->get();
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        $unique = 'unique:rental_rooms,room_code'.($this->room ? ','.$this->room->id : '');

        return [
            'room_code' => ['required', 'string', 'max:50', $unique],
            'type' => ['required', 'in:Standard,AC,En-Suite'],
            'floor' => ['required', 'integer', 'min:1', 'max:50'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'facilities' => ['nullable', 'string'],
            'max_occupants' => ['required', 'integer', 'min:1', 'max:10'],
            'area_m2' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,occupied,maintenance'],
            'is_featured' => ['boolean'],
            'selectedFacilities' => ['array'],
            'selectedFacilities.*' => ['integer', 'exists:facilities,id'],
            'newPhotos.*' => ['image', 'max:8192'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'newPhotos.*.image' => __('File harus berupa gambar (jpg, png, webp).'),
            'newPhotos.*.max' => __('Ukuran setiap foto maksimal 8 MB.'),
            'newPhotos.*.uploaded' => __('Foto gagal diunggah. Periksa batas ukuran upload server (upload_max_filesize / post_max_size di php.ini).'),
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        $data = collect($validated)->only([
            'room_code', 'type', 'floor', 'monthly_price', 'facilities',
            'max_occupants', 'area_m2', 'status', 'is_featured',
        ])->all();

        $statusChanged = $this->room && $this->room->status !== $data['status'];

        if ($this->room) {
            $this->room->update($data);
        } else {
            $this->room = RentalRoom::create($data);
        }

        $this->room->facilityList()->sync($this->selectedFacilities);

        foreach ($this->newPhotos as $photo) {
            $path = $photo->store('rooms', 'public');
            $isPrimary = $this->room->photos()->count() === 0;
            $this->room->photos()->create(['path' => $path, 'is_primary' => $isPrimary]);
            if ($isPrimary) {
                $this->room->update(['photo' => $path]);
            }
        }

        if ($statusChanged) {
            app(RoomService::class)->changeStatus($this->room->fresh(), $data['status']);
        }

        Flux::toast(variant: 'success', text: __('Kamar disimpan.'));

        return $this->redirect(route('rooms.show', $this->room), navigate: true);
    }

    public function deletePhoto(int $photoId): void
    {
        $photo = $this->room?->photos()->whereKey($photoId)->first();
        if ($photo) {
            Storage::disk('public')->delete($photo->path);
            $photo->delete();
            Flux::toast(variant: 'success', text: __('Foto dihapus.'));
        }
    }

    public function makePrimary(int $photoId): void
    {
        if ($this->room) {
            app(RoomService::class)->setPrimaryPhoto($this->room, $photoId);
            Flux::toast(variant: 'success', text: __('Foto utama diperbarui.'));
        }
    }
}; ?>

<div>
    <div class="mx-auto flex max-w-3xl flex-col gap-6">
        <x-page-header :title="$room ? __('Edit Kamar') : __('Tambah Kamar')" :subtitle="__('Detail kamar, fasilitas & foto')" icon="building-office-2" />

        <form wire:submit="save" class="flex flex-col gap-6">
            <flux:card class="flex flex-col gap-4">
                <div class="grid gap-4 md:grid-cols-2">
                    <flux:input wire:model="room_code" :label="__('Kode Kamar')" required />
                    <flux:select wire:model="type" :label="__('Tipe')">
                        <flux:select.option value="Standard">Standard</flux:select.option>
                        <flux:select.option value="AC">AC</flux:select.option>
                        <flux:select.option value="En-Suite">En-Suite</flux:select.option>
                    </flux:select>
                    <flux:input wire:model="floor" type="number" :label="__('Lantai')" required />
                    <flux:input wire:model="monthly_price" type="number" step="0.01" :label="__('Harga / Bulan')" required />
                    <flux:input wire:model="max_occupants" type="number" :label="__('Maks. Penghuni')" required />
                    <flux:input wire:model="area_m2" type="number" step="0.01" :label="__('Luas (m²)')" />
                </div>

                <flux:select wire:model="status" :label="__('Status')">
                    <flux:select.option value="available">{{ __('Kosong') }}</flux:select.option>
                    <flux:select.option value="occupied">{{ __('Terisi') }}</flux:select.option>
                    <flux:select.option value="maintenance">{{ __('Maintenance') }}</flux:select.option>
                </flux:select>

                <flux:textarea wire:model="facilities" :label="__('Catatan Fasilitas')" rows="2" />

                <flux:checkbox wire:model="is_featured" :label="__('Tandai sebagai kamar unggulan (featured)')" />
            </flux:card>

            <flux:card class="flex flex-col gap-3">
                <flux:heading size="lg">{{ __('Fasilitas') }}</flux:heading>
                <div class="grid gap-2 sm:grid-cols-3">
                    @foreach ($this->allFacilities as $facility)
                        <flux:checkbox wire:model="selectedFacilities" value="{{ $facility->id }}" :label="$facility->name" />
                    @endforeach
                </div>
            </flux:card>

            <flux:card class="flex flex-col gap-3">
                <flux:heading size="lg">{{ __('Foto Kamar') }}</flux:heading>

                @if ($room && $room->photos->isNotEmpty())
                    <div class="grid grid-cols-3 gap-3">
                        @foreach ($room->photos as $photo)
                            <div class="relative">
                                <img src="{{ Storage::url($photo->path) }}" class="aspect-square w-full rounded-lg object-cover" />
                                @if ($photo->is_primary)
                                    <flux:badge size="sm" color="green" class="absolute left-1 top-1">{{ __('Utama') }}</flux:badge>
                                @endif
                                <div class="mt-1 flex gap-1">
                                    @unless ($photo->is_primary)
                                        <flux:button size="xs" wire:click="makePrimary({{ $photo->id }})">{{ __('Jadikan Utama') }}</flux:button>
                                    @endunless
                                    <flux:button size="xs" variant="danger" wire:click="deletePhoto({{ $photo->id }})">{{ __('Hapus') }}</flux:button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <flux:input type="file" wire:model.live="newPhotos" multiple accept="image/*" :label="__('Upload foto (bisa banyak, maks. 8 MB per foto)')" />
                <flux:error name="newPhotos.*" />
                <div wire:loading wire:target="newPhotos">
                    <flux:text class="text-sm text-blue-500">{{ __('Mengunggah foto...') }}</flux:text>
                </div>
                @if ($newPhotos)
                    <flux:text class="text-sm text-zinc-500">{{ count($newPhotos) }} {{ __('foto siap diunggah') }}</flux:text>
                @endif
            </flux:card>

            <div class="flex gap-3">
                <flux:button type="submit" variant="primary">{{ __('Simpan') }}</flux:button>
                <flux:button :href="route('rooms.index')" variant="ghost" wire:navigate>{{ __('Batal') }}</flux:button>
            </div>
        </form>
    </div>
</div>
