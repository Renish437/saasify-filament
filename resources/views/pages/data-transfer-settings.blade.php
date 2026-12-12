<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end">
            <x-filament::button type="submit" icon="heroicon-o-check">
                {{ __('saasify::ui.data_transfer.save') }}
            </x-filament::button>
        </div>
    </form>

    <x-filament::section
        :heading="__('saasify::ui.data_transfer.resources')"
        :description="__('saasify::ui.data_transfer.resources_help')"
    >
        {{ $this->table }}
    </x-filament::section>
</x-filament-panels::page>
