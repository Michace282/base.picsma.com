<x-filament-panels::page>
    <x-filament-panels::form wire:model="form">
        {{ $this->form }}

        @if ($files)
            <p>Selected files: {{ count($files) }}</p>
        @else
            <p>No files selected.</p>
        @endif
    </x-filament-panels::form>
</x-filament-panels::page>