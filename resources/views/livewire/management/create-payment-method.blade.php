<div>
    <form wire:submit="create">
        {{ $this->form }}

        <x-filament::button 
            type="submit" 
            class="mt-4"
            icon="heroicon-m-sparkles"
        >
            Crear Método de Pago
        </x-filament::button>
    </form>

    <x-filament-actions::modals />
</div>
