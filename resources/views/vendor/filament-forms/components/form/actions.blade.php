@props([
    'actions' => [],
    'alignment' => null,
    'fullWidth' => false,
])

@if (!empty($actions))
    <div {{ $attributes->merge(['class' => 'filament-form-actions flex items-center gap-3' . ($fullWidth ? ' w-full' : '') . ($alignment ? ' justify-' . $alignment : '')]) }}>
        @foreach ($actions as $action)
            {{ $action }}
        @endforeach
    </div>
@endif