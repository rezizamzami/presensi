<x-auth-layout title="Masuk">
    <div class="text-center">
        <h1 class="text-2xl font-bold text-text">Masuk ke Presensi</h1>
        <p class="mt-1 text-text-secondary">Masuk dengan akun yang diberikan administrator.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
        @csrf

        <x-form-field id="email" label="Email" :error="$errors->first('email')">
            <x-input type="email" name="email" value="{{ old('email') }}" autocomplete="username" placeholder="Masukkan email" required autofocus />
        </x-form-field>

        <x-form-field id="password" label="Password" :error="$errors->first('password')">
            <x-input type="password" name="password" autocomplete="current-password" placeholder="Masukkan password" required />
        </x-form-field>

        <x-button type="submit" class="w-full">Masuk</x-button>
    </form>

    <p class="text-center text-sm text-text-muted">Lupa password? Hubungi administrator untuk mengatur ulang.</p>
</x-auth-layout>