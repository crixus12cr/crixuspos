<?php

namespace App\Livewire\Management;

use App\Models\User;
use Livewire\Component;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Illuminate\Contracts\View\View;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class ListUsers extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => User::query())
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Correo electrónico')
                    ->searchable(),

                TextColumn::make('role')
                    ->label('Rol')
                    ->badge()
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Crear Usuario')
                    ->icon('heroicon-m-plus')
                    ->url(fn (): string => route('users.create')),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Editar')
                    ->icon('heroicon-m-pencil-square')
                    ->url(fn (User $record): string => route('user.update', $record)),

                Action::make('delete')
                    ->label('Eliminar')
                    ->icon('heroicon-m-trash')
                    ->requiresConfirmation()
                    ->color('danger')
                    ->action(fn (User $record) => $record->delete())
                    ->successNotification(
                        Notification::make()
                            ->title('Usuario eliminado correctamente')
                            ->success()
                    ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([]),
            ]);
    }

    public function render(): View
    {
        return view('livewire.management.list-users');
    }
}
