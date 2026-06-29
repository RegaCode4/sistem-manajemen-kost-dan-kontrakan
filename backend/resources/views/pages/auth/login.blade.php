<x-layouts::auth.split :title="__('Masuk')">
    <div class="flex flex-col gap-2">
        <flux:heading size="xl" class="tracking-tight">{{ __('Selamat datang kembali') }}</flux:heading>
        <flux:text class="text-zinc-500">{{ __('Masuk ke dashboard Kostku. untuk mengelola properti Anda.') }}</flux:text>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <x-passkey-verify />

    <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
        @csrf

        <!-- Email Address -->
        <flux:input
            name="email"
            :label="__('Alamat email')"
            :value="old('email')"
            type="email"
            required
            autofocus
            autocomplete="email"
            placeholder="email@contoh.com"
            icon="envelope"
        />

        <!-- Password -->
        <div class="relative">
            <flux:input
                name="password"
                :label="__('Kata sandi')"
                type="password"
                required
                autocomplete="current-password"
                :placeholder="__('Kata sandi')"
                icon="lock-closed"
                viewable
            />

            @if (Route::has('password.request'))
                <flux:link class="absolute end-0 top-0 text-sm" :href="route('password.request')" wire:navigate>
                    {{ __('Lupa sandi?') }}
                </flux:link>
            @endif
        </div>

        <!-- Remember Me -->
        <flux:checkbox name="remember" :label="__('Ingat saya')" :checked="old('remember')" />

        <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
            {{ __('Masuk') }}
        </flux:button>
    </form>

    @if (Route::has('register'))
        <div class="space-x-1 text-center text-sm text-zinc-500 dark:text-zinc-400">
            <span>{{ __('Belum punya akun?') }}</span>
            <flux:link :href="route('register')" wire:navigate>{{ __('Daftar') }}</flux:link>
        </div>
    @endif
</x-layouts::auth.split>
