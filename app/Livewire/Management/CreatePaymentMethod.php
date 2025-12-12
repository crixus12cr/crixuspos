<?php

namespace App\Livewire\Management;

use Livewire\Component;
use Filament\Schemas\Schema;
use App\Models\PaymentMethod;
use Illuminate\Contracts\View\View;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class CreatePaymentMethod extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Crear Método de Pago')
                    ->description('Ingresa la información del nuevo método de pago')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->required(),

                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(4)
                            ->required(),
                    ])
            ])
            ->statePath('data')
            ->model(PaymentMethod::class);
    }

    public function create()
    {
        $data = $this->form->getState();

        $record = PaymentMethod::create($data);

        $this->form->model($record)->saveRelationships();

        Notification::make()
            ->title('¡Método de pago creado!')
            ->success()
            ->body('El método de pago se creó correctamente.')
            ->send();

        return redirect()->route('payment.method.index');
    }

    public function render(): View
    {
        return view('livewire.management.create-payment-method');
    }
}
