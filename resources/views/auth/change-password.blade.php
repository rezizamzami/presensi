<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $forced ? 'Buat Password Baru' : 'Ganti Password' }} - Presensi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface">
    <div class="min-h-screen flex flex-col items-center justify-center gap-6 p-6">
        <span class="font-semibold text-lg text-text">Presensi</span>

        <div class="w-full max-w-[420px] bg-white border border-border rounded-card shadow-sm p-8 flex flex-col gap-5">
            <div class="text-center">
                <h1 class="text-2xl font-bold text-text">{{ $forced ? 'Buat password baru' : 'Ganti password' }}</h1>
                <p class="text-text-secondary mt-1">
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
        </div>
    </div>
</body>
</html>