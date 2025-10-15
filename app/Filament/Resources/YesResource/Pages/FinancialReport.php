<?php

namespace App\Filament\Pages;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Str; // Ditambahkan untuk Str::slug()

class FinancialReport extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static string $view = 'filament.pages.financial-report';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?int $navigationSort = 1;

    // Properti untuk menyimpan data
    public Collection $transactions;
    public float $totalRevenue = 0;
    public float $totalProfit = 0;
    public string $filter = 'monthly'; // Filter default
    public string $period = '';

    public function mount(): void
    {
        $this->applyFilter($this->filter);
    }

    // Fungsi utama untuk mengambil dan memfilter data
    public function applyFilter(string $filter): void
    {
        $this->filter = $filter;
        $query = Transaction::with(['customer', 'motorcycle']);
        $now = Carbon::now();

        switch ($filter) {
            case 'daily':
                $query->whereDate('created_at', $now->today());
                $this->period = $now->format('d F Y');
                break;
            case 'weekly':
                $startOfWeek = $now->copy()->startOfWeek(Carbon::MONDAY);
                $endOfWeek = $now->copy()->endOfWeek(Carbon::SUNDAY);
                $query->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
                $this->period = 'Minggu Ini (' . $startOfWeek->format('d M') . ' - ' . $endOfWeek->format('d M') . ')';
                break;
            case 'yearly':
                $query->whereYear('created_at', $now->year);
                $this->period = 'Tahun ' . $now->year;
                break;
            case 'monthly':
            default:
                $query->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year);
                $this->period = 'Bulan ' . $now->format('F Y');
                break;
        }

        $this->transactions = $query->latest()->get();
        $this->updateTotals();
    }


    // Fungsi untuk mengupdate total pendapatan dan profit
    protected function updateTotals(): void
    {
        $this->totalRevenue = $this->transactions->sum('final_price');
        $this->totalProfit = $this->transactions->sum(function ($transaction) {
            return $transaction->final_price - $transaction->motorcycle->cost_price;
        });
    }

    // Fungsi untuk menambahkan tombol Aksi di header
    protected function getHeaderActions(): array
    {
        return [
            Action::make('print')
                ->label('Print')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->action(fn () => $this->dispatch('print-report')), // Menggunakan event browser

            Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->action(function () {
                    $pdf = Pdf::loadView('filament.pages.financial-report-pdf', [
                        'transactions' => $this->transactions,
                        'totalRevenue' => $this->totalRevenue,
                        'totalProfit' => $this->totalProfit,
                        'period' => $this->period,
                    ]);
                    
                    // --- AWAL PERUBAHAN ---
                    // Mengganti str_slug() dengan Str::slug() yang modern
                    $fileName = 'laporan-keuangan-' . Str::slug($this->period) . '.pdf';
                    // --- AKHIR PERUBAHAN ---
                    
                    return response()->streamDownload(fn() => print($pdf->output()), $fileName);
                }),
        ];
    }
}