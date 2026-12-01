@props([
    'type' => 'info',     // info | success | warning | error
    'title' => null,
])

@php
    $base = 'rounded-md p-4 border';
    $map = [
        'info' => 'bg-blue-50 text-blue-800 border-blue-200',
        'success' => 'bg-green-50 text-green-800 border-green-200',
        'warning' => 'bg-yellow-50 text-yellow-800 border-yellow-200',
        'error' => 'bg-red-50 text-red-800 border-red-200',
    ];
@endphp

<div {{ $attributes->merge(['class' => "$base " . ($map[$type] ?? $map['info'])]) }}>
    @isset($title)
        <div class="font-semibold mb-1">{{ $title }}</div>
    @endisset

    <div>{{ $slot }}</div>

    @isset($actions)
        <div class="mt-3">{{ $actions }}</div>
    @endisset
</div>

{{-- USO de la alerta
<x-alert type="success" title="¡Listo!" class="mb-4">
    Los cambios se guardaron correctamente.
    <x-slot:actions>
        <a href="{{ route('items.index') }}" class="underline">Volver</a>
    </x-slot:actions>
</x-alert>
--}}