{{-- Kerangka halaman masuk dan ganti password: latar, logo, kartu, dan footer. Isi kartu lewat slot. --}}
@props(['title'])
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Presensi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-text antialiased">
    <div class="flex min-h-dvh flex-col items-center justify-center gap-6 p-4 sm:p-6">
        <a href="{{ url('/') }}" class="rounded-control focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-600" aria-label="Presensi, ke halaman depan">
            <x-logo />
        </a>

        <main class="flex w-full max-w-[420px] flex-col gap-5 rounded-card border border-border bg-white p-6 shadow-card sm:p-8">
            {{ $slot }}
        </main>

        <p class="text-center text-xs text-text-muted">© {{ date('Y') }} Presensi · Absensi dan evaluasi kedisiplinan pegawai</p>
    </div>
</body>
</html>