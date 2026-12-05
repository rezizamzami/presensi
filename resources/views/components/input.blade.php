{{-- Kotak isian. id, bantuan, dan galat diambil dari x-form-field lewat @aware. Wajib dipakai di dalam x-form-field. --}}
@aware(['id', 'help', 'error'])
@props(['type' => 'text'])

@php
    // Daftar id harus sama persis dengan id yang dibuat x-form-field.
    $describedBy = collect([$help ? $id.'-help' : null, $error ? $id.'-error' : null])->filter()->implode(' ');
    // text-base (16 px) mencegah zoom otomatis di iOS (PRD 7.4).
    $control = 'block w-full min-h-11 rounded-control border border-border-strong bg-white px-3 text-base text-text placeholder:text-text-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 disabled:cursor-not-allowed disabled:bg-surface';
@endphp

<input
    id="{{ $id }}"
    type="{{ $type }}"
    @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
    @if ($error) aria-invalid="true" @endif
    {{ $attributes->merge(['class' => $control.($error ? ' border-danger-600' : '')]) }}
>