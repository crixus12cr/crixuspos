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

class EditUser extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public User $record;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->record->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Editar usuario')
                    ->description('Actualiza la información del usuario.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre'),

                        TextInput::make('email')
                            ->label('Correo electrónico')
                            ->unique(ignoreRecord: true),

                        Select::make('role')
                            ->label('Rol del usuario')
                            ->options([
                                'cashier' => 'Cajero',
                                'admin' => 'Administrador',
                                'other' => 'Otro',
                            ])
                            ->native(false),

                        TextInput::make('password')
                            ->label('Nueva contraseña (opcional)')
                            ->password()
                            ->revealable()
                            ->dehydrated(fn ($state) => filled($state)) 
                            // Solo envía el campo si contiene algo
                            ->nullable(),
                    ])
            ])
            ->statePath('data')
            ->model($this->record);
    }

    public function save()
    {
        $data = $this->form->getState();

        // Si viene password, se encripta
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            // Si está vacío, no se actualiza
            unset($data['password']);
        }

        $this->record->update($data);

        Notification::make()
            ->title('¡Usuario actualizado!')
            ->success()
            ->body("El usuario {$this->record->name} fue actualizado correctamente.")
            ->send();

        return redirect()->route('users.index');
    }

    public function render(): View
    {
        return view('livewire.management.edit-user');
    }
}
