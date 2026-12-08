<?php

namespace App\Filament\Widgets;

use App\Models\DailyMenu;
use App\Models\Order;
use App\Models\SpecialOrder;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $todayEnglish = strtolower(now()->format('l'));
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $pendingSpecialOrders = SpecialOrder::where('status', 'pending')->count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $activeDailyMenus = DailyMenu::where('day_of_week', $todayEnglish)->count();

        return [
            Stat::make('Total Pesanan Reguler', $totalOrders)
                ->description($pendingOrders . ' pesanan menunggu konfirmasi')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color($pendingOrders > 0 ? 'warning' : 'success'),

            Stat::make('Pesanan Khusus (Acara)', $pendingSpecialOrders)
                ->description('Permintaan katering/custom butuh review')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color($pendingSpecialOrders > 0 ? 'danger' : 'success'),

            Stat::make('Total Penjualan Aktif', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Total omzet pesanan reguler')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Menu Terjadwal Hari Ini', $activeDailyMenus)
                ->description(ucfirst(DailyMenu::getDayNameInIndonesian($todayEnglish)))
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),
        ];
    }
}
