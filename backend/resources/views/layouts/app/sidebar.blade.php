<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header class="flex items-center justify-between">
                <div class="in-data-flux-sidebar-collapsed-desktop:hidden">
                    <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                </div>
                <flux:sidebar.toggle icon="bars-2" class="in-data-flux-sidebar-collapsed-desktop:mx-auto" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.item icon="magnifying-glass" href="#" class="mb-2">
                    {{ __('Search...') }}
                </flux:sidebar.item>

                <div class="px-3 py-2 in-data-flux-sidebar-collapsed-desktop:hidden mt-2">
                    <div class="text-xs text-zinc-400 font-semibold uppercase tracking-wider leading-none">{{ __('Overview') }}</div>
                </div>
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                    {{ __('Dashboard') }}
                </flux:sidebar.item>

                <div class="px-3 py-2 in-data-flux-sidebar-collapsed-desktop:hidden mt-4">
                    <div class="text-xs text-zinc-400 font-semibold uppercase tracking-wider leading-none">{{ __('Properti') }}</div>
                </div>
                <flux:sidebar.item icon="building-office-2" :href="route('rooms.index')" :current="request()->routeIs('rooms.*')" wire:navigate>
                    {{ __('Kamar') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="users" :href="route('contracts.index')" :current="request()->routeIs('contracts.*')" wire:navigate>
                    {{ __('Penyewa & Kontrak') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="wrench-screwdriver" :href="route('maintenance.index')" :current="request()->routeIs('maintenance.*')" wire:navigate>
                    {{ __('Maintenance') }}
                </flux:sidebar.item>

                <div class="px-3 py-2 in-data-flux-sidebar-collapsed-desktop:hidden mt-4">
                    <div class="text-xs text-zinc-400 font-semibold uppercase tracking-wider leading-none">{{ __('Keuangan') }}</div>
                </div>
                <flux:sidebar.item icon="document-text" :href="route('invoices.index')" :current="request()->routeIs('invoices.*')" wire:navigate>
                    {{ __('Invoice') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="banknotes" :href="route('payments.index')" :current="request()->routeIs('payments.*')" wire:navigate>
                    {{ __('Pembayaran') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="arrow-trending-down" :href="route('expenses.index')" :current="request()->routeIs('expenses.*')" wire:navigate>
                    {{ __('Pengeluaran') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="chart-bar" :href="route('reports.index')" :current="request()->routeIs('reports.*')" wire:navigate>
                    {{ __('Laporan') }}
                </flux:sidebar.item>

                <div class="px-3 py-2 in-data-flux-sidebar-collapsed-desktop:hidden mt-4">
                    <div class="text-xs text-zinc-400 font-semibold uppercase tracking-wider leading-none">{{ __('Lainnya') }}</div>
                </div>
                <flux:sidebar.item icon="inbox-arrow-down" :href="route('bookings.index')" :current="request()->routeIs('bookings.*')" wire:navigate>
                    {{ __('Pengajuan Sewa') }}
                </flux:sidebar.item>
                @if (auth()->user()?->isOwner())
                    <flux:sidebar.item icon="cog-6-tooth" :href="route('manage-settings.index')" :current="request()->routeIs('manage-settings.*')" wire:navigate>
                        {{ __('Pengaturan') }}
                    </flux:sidebar.item>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
