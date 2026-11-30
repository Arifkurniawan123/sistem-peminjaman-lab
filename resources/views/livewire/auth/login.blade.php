<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Masuk Sebagai Admin Gudang')" :description="__('Masukkan email dan password untuk login')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input name="email" :label="__('Email address')" :value="old('email')" type="email" required
                autofocus autocomplete="email" placeholder="email@gmail.com" />

            <!-- Password -->
            <div class="relative">
                <flux:input name="password" :label="__('Password')" type="password" required
                    autocomplete="current-password" :placeholder="__('Password')" viewable />
            </div>

            <!-- Remember Me -->
            <flux:checkbox name="remember" :label="__('Ingat Saya?')" :checked="old('remember')" />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
                    {{ __('Log in') }}
                </flux:button>
            </div>

            <div class="mt-6 text-center">
                <div class="relative flex items-center justify-center mb-4">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-zinc-200 dark:border-zinc-700"></div>
                    </div>
                    <div class="relative bg-white dark:bg-zinc-800 px-3 text-xs text-zinc-500">
                        atau
                    </div>
                </div>

                <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-2">
                    Ingin meminjam alat atau bahan?
                </p>
                <flux:button :href="route('peminjam.form')" variant="ghost" icon="arrow-right" class="w-full">
                    Masuk ke Form Peminjaman
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::auth>
