<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white antialiased dark:bg-zinc-900">
        <div class="relative grid h-dvh flex-col items-center justify-center lg:max-w-none lg:grid-cols-2">
            {{-- Brand panel --}}
            <div class="relative hidden h-full flex-col overflow-hidden bg-teal-700 p-10 text-white lg:flex">
                {{-- decorative gradient + grid pattern --}}
                <div class="absolute inset-0 bg-gradient-to-br from-teal-600 via-teal-700 to-teal-900"></div>
                <div class="absolute inset-0 opacity-[0.07]" aria-hidden="true"
                    style="background-image: linear-gradient(white 1px, transparent 1px), linear-gradient(90deg, white 1px, transparent 1px); background-size: 32px 32px;"></div>
                <div class="absolute -right-24 -top-24 size-96 rounded-full bg-teal-400/20 blur-3xl" aria-hidden="true"></div>
                <div class="absolute -bottom-32 -left-16 size-96 rounded-full bg-emerald-400/10 blur-3xl" aria-hidden="true"></div>

                {{-- brand --}}
                <a href="{{ route('home') }}" class="relative z-20 flex items-center gap-3 text-lg font-semibold" wire:navigate>
                    <span class="flex size-10 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/25 backdrop-blur">
                        <x-app-logo-icon class="size-6 fill-current text-white" />
                    </span>
                    <span class="text-xl tracking-tight">{{ config('app.name', 'Kostku.') }}</span>
                </a>

                {{-- value props --}}
                <div class="relative z-20 my-auto flex flex-col gap-8">
                    <div class="flex flex-col gap-3">
                        <flux:heading size="xl" class="!text-3xl font-bold leading-tight text-white">
                            {{ __('Kelola kos & kontrakan dalam satu tempat.') }}
                        </flux:heading>
                        <flux:text class="max-w-md text-base text-teal-50/80">
                            {{ __('Kamar, penyewa, tagihan, dan laporan keuangan — terpusat, otomatis, dan real-time.') }}
                        </flux:text>
                    </div>

                    <ul class="flex flex-col gap-4">
                        @foreach ([
                            ['icon' => 'building-office-2', 'text' => __('Manajemen kamar & ketersediaan real-time')],
                            ['icon' => 'document-text', 'text' => __('Invoice otomatis & pengingat jatuh tempo')],
                            ['icon' => 'chart-bar', 'text' => __('Laporan pemasukan & pengeluaran lengkap')],
                        ] as $feature)
                            <li class="flex items-center gap-3">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-white/15 ring-1 ring-white/20">
                                    <flux:icon :name="$feature['icon']" variant="mini" class="text-white" />
                                </span>
                                <flux:text class="text-sm font-medium text-teal-50/90">{{ $feature['text'] }}</flux:text>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="relative z-20 text-xs text-teal-100/50">
                    &copy; {{ now()->year }} {{ config('app.name', 'Kostku.') }} — {{ __('Sistem Manajemen Kos & Kontrakan') }}
                </div>
            </div>

            {{-- Form panel --}}
            <div class="flex h-full w-full items-center justify-center px-6 py-10 sm:px-0">
                <div class="mx-auto flex w-full max-w-sm flex-col justify-center gap-6">
                    {{-- mobile brand --}}
                    <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 font-semibold lg:hidden" wire:navigate>
                        <span class="flex size-9 items-center justify-center rounded-lg bg-teal-600 text-white">
                            <x-app-logo-icon class="size-5 fill-current text-white" />
                        </span>
                        <span class="text-lg tracking-tight">{{ config('app.name', 'Kostku.') }}</span>
                    </a>

                    {{ $slot }}
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
