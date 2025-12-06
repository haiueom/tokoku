<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Produk', Product::count())
                ->description('Semua produk terdaftar')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),

            Stat::make('Produk Aktif', Product::where('is_active', true)->count())
                ->description('Siap dijual')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Stok Menipis', Product::where('stock', '<', 5)->count())
                ->description('Kurang dari 5 item')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
