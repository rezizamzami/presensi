{{-- Kotak isian. id, bantuan, dan galat diambil dari x-form-field lewat @aware. Wajib dipakai di dalam x-form-field. --}}
@aware(['id', 'help', 'error'])
@props(['type' => 'text'])

@php
    // Daftar id harus sama persis dengan id yang dibuat x-form-field.
    $describedBy = collect([$help ? $id.'-help' : null, $error ? $id.'-error' : null])->filter()->implode(' ');
    // text-base (16 px) mencegah zoom otomatis di iOS (PRD 7.4).
    $control = 'block w-full min-h-11 rounded-control border border-border-strong bg-white px-3 text-base text-text placeholder:text-text-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 disabled:cursor-not-allowed disabled:bg-surface';
    $isPassword = $type === 'password';
    // pr-12 memberi ruang untuk tombol mata; ::-ms-reveal disembunyikan agar Edge tidak menampilkan mata kedua.
    $classes = $control.($isPassword ? ' pr-12 [&::-ms-reveal]:hidden' : '').($error ? ' border-danger-600' : '');
@endphp

@if ($isPassword)
    <div class="relative" x-data="{ show: false }">
        <input
            id="{{ $id }}"
            type="password"
            x-bind:type="show ? 'text' : 'password'"
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            @if ($error) aria-invalid="true" @endif
            {{ $attributes->merge(['class' => $classes]) }}
        >

        {{-- Disembunyikan sampai Alpine aktif, supaya tanpa JavaScript tidak ada tombol mati. Label tetap, status dibaca dari aria-pressed (pola toggle button WAI-ARIA). --}}
        <button
            type="button"
            hidden
            x-bind:hidden="false"
            x-on:click="show = !show"
            aria-label="Tampilkan password"
            aria-controls="{{ $id }}"
            aria-pressed="false"
            x-bind:aria-pressed="show ? 'true' : 'false'"
            class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-control text-text-muted hover:text-text focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600"
        >
            <svg x-show="!show" class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                <circle cx="12" cy="12" r="3" />
            </svg>
            <svg x-show="show" class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                <path d="m2 2 20 20" />
            </svg>
        </button>
    </div>
@else
    <input
        id="{{ $id }}"
        type="{{ $type }}"
        @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
        @if ($error) aria-invalid="true" @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
@endif