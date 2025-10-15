<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class SalesChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Penjualan 15 Hari Terakhir';

    protected static ?int $sort = 2; // Urutan widget, di bawah StatsOverview

    protected function getData(): array
    {
        $data = Transaction::select('created_at')
            ->where('created_at', '>=', Carbon::now()->subDays(15))
            ->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->created_at)->format('d M'); // grouping by day
            });

        $labels = [];
        $values = [];

        // Loop 15 hari dari sekarang ke belakang
        for ($i = 14; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dateKey = $date->format('d M');
            $labels[] = $dateKey;
            $values[] = isset($data[$dateKey]) ? count($data[$dateKey]) : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Penjualan Motor',
                    'data' => $values,
                    'backgroundColor' => '#36A2EB',
                    'borderColor' => '#9BD0F5',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // Anda bisa ganti ke 'line', 'pie', dll.
    }
}