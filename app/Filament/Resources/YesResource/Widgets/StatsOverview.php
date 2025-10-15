<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Motorcycle;
use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $transactions = Transaction::with('motorcycle')->get();
        $totalProfit = $transactions->sum(function ($transaction) {
            return $transaction->final_price - $transaction->motorcycle->cost_price;
        });
        
        return [
            Stat::make('Total Keuntungan', 'Rp ' . number_format($totalProfit, 0, ',', '.'))
                ->description('Keuntungan bersih dari semua penjualan')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]),

            Stat::make('Total Pendapatan', 'Rp ' . number_format($transactions->sum('final_price'), 0, ',', '.'))
                ->description('Total uang masuk dari penjualan')
                ->color('primary'),

            Stat::make('Motor Siap Jual', Motorcycle::where('status', 'Ready')->count())
                ->description('Jumlah stok motor yang tersedia')
                ->color('info'),
        ];
    }
}