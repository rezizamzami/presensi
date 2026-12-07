{{-- Komponen tombol dasar. Varian dan atribut diatur lewat props. --}}
@props(['type' => 'button', 'variant' => 'primary'])

@php
    // type default "button" supaya tombol di dalam form tidak mengirim form tanpa sengaja.
    // min-h-11 (44 px) memenuhi target sentuh minimal di PRD 7.5 dan WCAG 2.2.
    $base = 'inline-flex min-h-11 items-center justify-center rounded-control px-4 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 disabled:cursor-not-allowed disabled:opacity-50';
    $variants = [
        'primary' => 'bg-brand-600 text-white hover:bg-brand-700',
        'secondary' => 'border border-border-strong bg-white text-text hover:bg-surface',
    ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $base.' '.$variants[$variant]]) }}>
    {{ $slot }}
</button>