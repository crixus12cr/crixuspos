<?php

namespace App\Livewire\Management;

use App\Models\User;
use Livewire\Component;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Illuminate\Support\Facades\Hash;

class CreateUser extends Component implements HasActions, HasSchemas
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
                Section::make('Crear usuario')
                    ->description('Agrega los datos del nuevo usuario.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->required(),

                        TextInput::make('email')
                            ->label('Correo electrónico')
                            ->required()
                            ->unique(),

                        Select::make('role')
                            ->label('Rol del usuario')
                            ->required()
                            ->options([
                                'cashier' => 'Cajero',
                                'admin' => 'Administrador',
                                'other' => 'Otro',
                            ])
                            ->native(false),

                        TextInput::make('password')
                            ->label('Contraseña')
                            ->required()
                            ->password()
                            ->revealable(),
                    ])
            ])
            ->statePath('data')
            ->model(User::class);
    }

    public function create()
    {
        $data = $this->form->getState();

        // Encriptar contraseña
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // Crear usuario
        $record = User::create($data);

        // Guardar relaciones si existieran
        $this->form->model($record)->saveRelationships();

        // Notificación
        Notification::make()
            ->title('¡Usuario creado!')
            ->success()
            ->body("El usuario fue creado correctamente.")
            ->send();

        // Redirigir al listado
        return redirect()->route('users.index');
    }

    public function render(): View
    {
        return view('livewire.management.create-user');
    }
}
