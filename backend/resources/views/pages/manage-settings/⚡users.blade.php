<?php

use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Manajemen User')] class extends Component {
    public ?int $editingId = null;

    public string $name = '';
    public string $email = '';
    public string $role = 'admin';
    public string $password = '';
    public bool $is_active = true;

    #[Computed]
    public function users()
    {
        return User::query()->orderBy('name')->get();
    }

    public function edit(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->is_active = $user->is_active;
        $this->password = '';
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'email', 'role', 'password', 'is_active']);
        $this->role = 'admin';
        $this->is_active = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->editingId)],
            'role' => ['required', 'in:owner,admin'],
            'is_active' => ['boolean'],
            'password' => [$this->editingId ? 'nullable' : 'required', 'string', 'min:8'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $validated['is_active'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($this->editingId) {
            User::findOrFail($this->editingId)->update($data);
        } else {
            $data['email_verified_at'] = now();
            User::create($data);
        }

        $this->resetForm();
        unset($this->users);
        Flux::toast(variant: 'success', text: __('User disimpan.'));
    }

    public function delete(int $id): void
    {
        if (auth()->id() === $id) {
            Flux::toast(variant: 'danger', text: __('Tidak dapat menghapus akun sendiri.'));

            return;
        }

        User::findOrFail($id)->delete();
        unset($this->users);
        Flux::toast(variant: 'success', text: __('User dihapus.'));
    }
}; ?>

<div>
    <div class="mx-auto flex max-w-4xl flex-col gap-6">
        <x-page-header :title="__('Manajemen User & Staff')" :subtitle="__('Manajemen user & hak akses')" icon="users">
            <x-slot:actions>
                <flux:button :href="route('manage-settings.index')" variant="ghost" wire:navigate>{{ __('Kembali') }}</flux:button>
            </x-slot:actions>
        </x-page-header>

        <flux:card>
            <flux:heading size="lg" class="mb-3">{{ $editingId ? __('Edit User') : __('Tambah User') }}</flux:heading>
            <form wire:submit="save" class="grid gap-3 md:grid-cols-2">
                <flux:input wire:model="name" :label="__('Nama')" required />
                <flux:input wire:model="email" type="email" :label="__('Email')" required />
                <flux:select wire:model="role" :label="__('Role')">
                    <flux:select.option value="owner">{{ __('Owner') }}</flux:select.option>
                    <flux:select.option value="admin">{{ __('Admin / Staff') }}</flux:select.option>
                </flux:select>
                <flux:input wire:model="password" type="password" :label="$editingId ? __('Password (kosongkan jika tetap)') : __('Password')" />
                <flux:checkbox wire:model="is_active" :label="__('Aktif')" />
                <div class="flex items-end gap-2">
                    <flux:button type="submit" variant="primary">{{ __('Simpan') }}</flux:button>
                    @if ($editingId)
                        <flux:button type="button" variant="ghost" wire:click="resetForm">{{ __('Batal') }}</flux:button>
                    @endif
                </div>
            </form>
        </flux:card>

        <flux:card>
            <div class="overflow-x-auto"><flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Nama') }}</flux:table.column>
                    <flux:table.column>{{ __('Email') }}</flux:table.column>
                    <flux:table.column>{{ __('Role') }}</flux:table.column>
                    <flux:table.column>{{ __('Status') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach ($this->users as $user)
                        <flux:table.row>
                            <flux:table.cell>{{ $user->name }}</flux:table.cell>
                            <flux:table.cell>{{ $user->email }}</flux:table.cell>
                            <flux:table.cell><flux:badge size="sm" :color="$user->role === 'owner' ? 'purple' : 'blue'">{{ $user->role }}</flux:badge></flux:table.cell>
                            <flux:table.cell><flux:badge size="sm" :color="$user->is_active ? 'green' : 'zinc'">{{ $user->is_active ? __('Aktif') : __('Nonaktif') }}</flux:badge></flux:table.cell>
                            <flux:table.cell>
                                <div class="flex gap-1">
                                    <flux:button size="xs" wire:click="edit({{ $user->id }})">{{ __('Edit') }}</flux:button>
                                    <flux:button size="xs" variant="danger" wire:click="delete({{ $user->id }})" wire:confirm="{{ __('Hapus user?') }}">{{ __('Hapus') }}</flux:button>
                                </div>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table></div>
        </flux:card>
    </div>
</div>
