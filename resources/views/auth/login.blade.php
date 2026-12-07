<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Presensi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface">
    <div class="min-h-screen flex flex-col items-center justify-center gap-6 p-6">
        <span class="font-semibold text-lg text-text">Presensi</span>

        <div class="w-full max-w-[420px] bg-white border border-border rounded-card shadow-sm p-8 flex flex-col gap-5">
            <div class="text-center">
                <h1 class="text-2xl font-bold text-text">Masuk ke Presensi</h1>
                <p class="text-text-secondary mt-1">Masuk dengan akun yang diberikan administrator.</p>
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
        </div>

        <span class="text-xs text-text-muted">© {{ date('Y') }} Presensi · Absensi dan evaluasi kedisiplinan pegawai</span>
    </div>
</body>
</html>