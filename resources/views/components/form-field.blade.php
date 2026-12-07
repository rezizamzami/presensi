{{-- Judul, kotak isian, bantuan, dan galat dalam satu blok. id harus sama dengan id di x-input. --}}
@props(['id', 'label', 'help' => null, 'error' => null])

<div class="flex flex-col gap-2">
    <label for="{{ $id }}" class="text-sm font-semibold text-text">{{ $label }}</label>

    {{ $slot }}

    @if ($help)
        <p id="{{ $id }}-help" class="text-sm text-text-muted">{{ $help }}</p>
    @endif

    @if ($error)
        <p id="{{ $id }}-error" class="text-sm text-danger-600">{{ $error }}</p>
    @endif
</div>