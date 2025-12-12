<?php

namespace App\Livewire;

use App\Models\Sale;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class LatestSales extends TableWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Sale::query()->with(['customer', 'saleItems']))
            ->heading('Últimas Ventas')
            ->description('Lista de las ventas más recientes')
            ->columns([
                TextColumn::make('customer.name')
                    ->label('Cliente')
                    ->sortable()
                    ->searchable()
                    ->placeholder('Sin cliente'),
                    
                TextColumn::make('saleItems.item.name')
                    ->label('Productos Vendidos')
                    ->bulleted()
                    ->limitList(2)
                    ->expandableLimitedList()
                    ->placeholder('Sin productos'),
                    
                TextColumn::make('total')
                    ->label('Total')
                    ->money('USD')
                    ->sortable()
                    ->color('success')
                    ->numeric(),
                    
                TextColumn::make('discount')
                    ->label('Descuento')
                    ->money('USD')
                    ->color('danger')
                    ->placeholder('0.00')
                    ->numeric(),
                    
                TextColumn::make('paid_amount')
                    ->label('Pagado')
                    ->money('USD')
                    ->color('success')
                    ->numeric(),
                    
                TextColumn::make('paymentMethod.name')
                    ->label('Método de Pago')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'Efectivo' => 'success',
                        'Tarjeta' => 'warning',
                        'Transferencia' => 'info',
                        default => 'gray',
                    })
                    ->placeholder('No especificado'),
                    
                // TextColumn::make('sale_date')
                //     ->label('Fecha')
                //     ->dateTime('d/m/Y H:i')
                //     ->sortable()
                //     ->toggleable(),
                    
                // TextColumn::make('status')
                //     ->label('Estado')
                //     ->badge()
                //     ->color(fn ($state): string => match ($state) {
                //         'completed' => 'success',
                //         'pending' => 'warning',
                //         'cancelled' => 'danger',
                //         default => 'gray',
                //     })
                //     ->formatStateUsing(fn ($state): string => match ($state) {
                //         'completed' => 'Completado',
                //         'pending' => 'Pendiente',
                //         'cancelled' => 'Cancelado',
                //         default => $state,
                //     }),
            ])
            ->filters([
                // Filtros pueden agregarse aquí
            ])
            ->headerActions([
                // Acciones de cabecera pueden agregarse aquí
            ])
            ->recordActions([
                // Acciones por registro pueden agregarse aquí
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // Acciones masivas pueden agregarse aquí
                ]),
            ])
            ->emptyStateHeading('No hay ventas registradas')
            ->emptyStateDescription('Comienza a realizar ventas para verlas aquí.')
            ->emptyStateIcon('heroicon-o-shopping-cart')
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50]);
    }
}