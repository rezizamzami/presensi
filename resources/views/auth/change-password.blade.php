<x-auth-layout :title="$forced ? 'Buat Password Baru' : 'Ganti Password'">
    <div class="text-center">
        <h1 class="text-2xl font-bold text-text">{{ $forced ? 'Buat password baru' : 'Ganti password' }}</h1>
        <p class="mt-1 text-text-secondary">
            {{ $forced ? 'Password sementara harus diganti sebelum Anda bisa memakai sistem.' : 'Masukkan password lama, lalu password baru.' }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-5">
        @csrf
        @method('PUT')

        <x-form-field id="current_password" :label="$forced ? 'Password awal dari administrator' : 'Password lama'" :error="$errors->first('current_password')">
            <x-input type="password" name="current_password" autocomplete="current-password" required autofocus />
        </x-form-field>

        <x-form-field id="password" label="Password baru" help="Minimal 8 karakter. Boleh ditempel dari pengelola password." :error="$errors->first('password')">
            <x-input type="password" name="password" autocomplete="new-password" required />
        </x-form-field>

        <x-form-field id="password_confirmation" label="Ulangi password baru">
            <x-input type="password" name="password_confirmation" autocomplete="new-password" required />
        </x-form-field>

        <x-button type="submit" class="w-full">Simpan password</x-button>
    </form>

    @if ($forced)
        {{-- Form terpisah: logout wajib POST dan tidak boleh bersarang di form ganti password. --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-button type="submit" variant="secondary" class="w-full">Keluar</x-button>
        </form>
    @endif
</x-auth-layout>