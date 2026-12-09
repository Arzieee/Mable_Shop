<x-guest-layout>
    <!-- Judul Singkat Form -->
    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold text-amber-950">Masuk ke Akun</h2>
        <p class="text-xs text-amber-900/70 mt-1">Silakan masukkan email dan password Anda</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="!text-amber-950 font-semibold" />
            <x-text-input id="email"
                class="block mt-1 w-full bg-[#FAF8F5]/60 !border-amber-900/20 !text-amber-950 focus:!border-amber-800 focus:!ring-amber-800"
                type="email"
                name="email"
                :value="old('email')"
                required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="!text-amber-950 font-semibold" />

            <x-text-input id="password"
                class="block mt-1 w-full bg-[#FAF8F5]/60 !border-amber-900/20 !text-amber-950 focus:!border-amber-800 focus:!ring-amber-800"
                type="password"
                name="password"
                required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-amber-900/30 text-amber-900 shadow-sm focus:ring-amber-800"
                    name="remember">
                <span class="ms-2 text-sm text-amber-900/80">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-5">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-amber-900/80 hover:text-amber-950 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3 !bg-amber-900 hover:!bg-amber-800 focus:!bg-amber-800 active:!bg-amber-950 focus:!ring-amber-800">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
