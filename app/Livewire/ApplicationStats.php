<?php

namespace App\Livewire;

use App\Models\Item;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ApplicationStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        // Obtener estadísticas adicionales
        $totalSalesAmount = Sale::sum('total');
        $averageSale = Sale::avg('total');
        $itemsLowStock = Item::whereHas('inventory', fn($q) => $q->where('quantity', '<=', 5))->count();
        
        // Ventas del mes actual
        $currentMonthSales = Sale::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');
            
        // Ventas del mes anterior
        $lastMonthSales = Sale::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total');
            
        // Calcular diferencia porcentual
        $salesGrowth = $lastMonthSales > 0 
            ? (($currentMonthSales - $lastMonthSales) / $lastMonthSales) * 100 
            : ($currentMonthSales > 0 ? 100 : 0);

        return [
            Stat::make('Total de Productos', Item::count())
                ->description('Productos registrados en el sistema')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary')
                ->chart($this->getItemsChartData())
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),
                
            Stat::make('Productos con Bajo Stock', $itemsLowStock)
                ->description('Productos con 5 unidades o menos')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($itemsLowStock > 0 ? 'danger' : 'success')
                ->descriptionColor($itemsLowStock > 0 ? 'danger' : 'success')
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),
                
            Stat::make('Usuarios Registrados', User::count())
                ->description('Usuarios activos en el sistema')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info')
                ->chart($this->getUsersChartData())
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),
                
            Stat::make('Total de Ventas', Sale::count())
                ->description('Ventas completadas')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('success')
                ->chart($this->getSalesChartData())
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),
                
            Stat::make('Ingresos Totales', '$' . number_format($totalSalesAmount, 2))
                ->description('Suma total de todas las ventas')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('warning')
                ->chart($this->getRevenueChartData())
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),
                
            Stat::make('Ventas del Mes', '$' . number_format($currentMonthSales, 2))
                ->description($this->getSalesGrowthDescription($salesGrowth))
                ->descriptionIcon($salesGrowth >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->descriptionColor($salesGrowth >= 0 ? 'success' : 'danger')
                ->color($salesGrowth >= 0 ? 'success' : 'danger')
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),
                
            Stat::make('Ticket Promedio', '$' . number_format($averageSale ?? 0, 2))
                ->description('Promedio por venta')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('gray')
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),
        ];
    }
    
    /**
     * Obtener datos para el gráfico de productos
     */
    private function getItemsChartData(): array
    {
        // Datos de los últimos 7 días para productos agregados
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Item::whereDate('created_at', $date->toDateString())->count();
            $data[] = $count;
        }
        return $data;
    }
    
    /**
     * Obtener datos para el gráfico de usuarios
     */
    private function getUsersChartData(): array
    {
        // Datos de los últimos 7 días para usuarios registrados
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = User::whereDate('created_at', $date->toDateString())->count();
            $data[] = $count;
        }
        return $data;
    }
    
    /**
     * Obtener datos para el gráfico de ventas
     */
    private function getSalesChartData(): array
    {
        // Datos de los últimos 7 días para ventas
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Sale::whereDate('created_at', $date->toDateString())->count();
            $data[] = $count;
        }
        return $data;
    }
    
    /**
     * Obtener datos para el gráfico de ingresos
     */
    private function getRevenueChartData(): array
    {
        // Datos de los últimos 7 días para ingresos
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $total = Sale::whereDate('created_at', $date->toDateString())->sum('total');
            $data[] = $total / 100; // Dividir para que el gráfico sea más legible
        }
        return $data;
    }
    
    /**
     * Obtener descripción del crecimiento de ventas
     */
    private function getSalesGrowthDescription(float $growth): string
    {
        if ($growth > 0) {
            return '↑ ' . number_format(abs($growth), 1) . '% vs mes anterior';
        } elseif ($growth < 0) {
            return '↓ ' . number_format(abs($growth), 1) . '% vs mes anterior';
        } else {
            return 'Sin cambios vs mes anterior';
        }
    }
}