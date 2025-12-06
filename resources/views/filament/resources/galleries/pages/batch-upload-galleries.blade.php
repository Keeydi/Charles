@php /** @var \App\Filament\Resources\Galleries\Pages\BatchUploadGalleries $this */ @endphp

<x-filament-panels::page>
    <form wire:submit.prevent="submit" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end">
            <x-filament::button type="submit">
                Upload Photos
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>







