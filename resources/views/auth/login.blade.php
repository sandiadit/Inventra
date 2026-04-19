<x-guest-layout>
    {{-- Logo + Brand --}}
    <div class="text-center mb-8">
        <img src="{{ asset('images/logo.png') }}" alt="Inventra" style="height:80px; object-fit:contain;"
            class="mx-auto mb-3">
        <p class="text-sm text-gray-500 mt-1">Sistem Manajemen Inventaris Kantor</p>
    </div>

    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Error: belum diapprove --}}
    @if($errors->has('email'))
        <div class="mb-4 p-3 rounded-lg text-sm" style="background:#fef2f2; color:#b91c1c; border:1px solid #fecaca;">
            <i class="bi bi-exclamation-circle me-1"></i>
            {{ $errors->first('email') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autofocus autocomplete="username" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="current-password" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 shadow-sm" name="remember">
                <span class="ms-2 text-sm text-gray-600 font-medium">Ingat Saya</span>
            </label>
            @if(Route::has('password.request'))
                <a class="text-sm font-semibold no-underline" style="color:#1a7a4a"
                    href="{{ route('password.request') }}">Lupa Password?</a>
            @endif
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center text-base py-3">
                Masuk
            </x-primary-button>
        </div>

        <p class="text-center text-sm text-gray-500 mt-4">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold no-underline" style="color:#1a7a4a">Daftar di
                sini</a>
        </p>
    </form>
</x-guest-layout>