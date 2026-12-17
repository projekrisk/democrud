<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Transaction;
use App\Support\Rupiah;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PosStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $todayRevenue = Transaction::query()
            ->where('status', 'selesai')
            ->whereDate('created_at', today())
            ->sum('total');

        $todayCount = Transaction::query()
            ->where('status', 'selesai')
            ->whereDate('created_at', today())
            ->count();

        $lowStockCount = Product::query()
            ->where('is_active', true)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();

        $activeProducts = Product::query()
            ->where('is_active', true)
            ->count();

        return [
            Stat::make('Omzet Hari Ini', Rupiah::format($todayRevenue))
                ->description('Total penjualan selesai hari ini')
                ->color('success'),
            Stat::make('Transaksi Hari Ini', (string) $todayCount)
                ->description('Jumlah struk terjual')
                ->color('info'),
            Stat::make('Stok Menipis', (string) $lowStockCount)
                ->description('Produk perlu restock')
                ->color($lowStockCount > 0 ? 'danger' : 'success'),
            Stat::make('Produk Aktif', (string) $activeProducts)
                ->description('Siap dijual di kasir')
                ->color('primary'),
        ];
    }
}
