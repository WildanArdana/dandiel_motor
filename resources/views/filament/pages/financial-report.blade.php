{{-- resources/views/filament/pages/financial-report.blade.php --}}
<x-filament-panels::page>
    {{-- Grup Tombol Filter --}}
    <div class="flex items-center space-x-2 p-4 bg-white rounded-xl shadow-sm dark:bg-gray-800">
        <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Filter Laporan:</span>
        <x-filament::button
            wire:click="applyFilter('daily')"
            color="{{ $this->filter === 'daily' ? 'primary' : 'gray' }}">
            Harian
        </x-filament::button>
        <x-filament::button
            wire:click="applyFilter('weekly')"
            color="{{ $this->filter === 'weekly' ? 'primary' : 'gray' }}">
            Mingguan
        </x-filament::button>
        <x-filament::button
            wire:click="applyFilter('monthly')"
            color="{{ $this->filter === 'monthly' ? 'primary' : 'gray' }}">
            Bulanan
        </x-filament::button>
        <x-filament::button
            wire:click="applyFilter('yearly')"
            color="{{ $this->filter === 'yearly' ? 'primary' : 'gray' }}">
            Tahunan
        </x-filament::button>
    </div>

    {{-- Bagian Ringkasan --}}
    <div id="report-content"> {{-- ID untuk area Print --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div class="p-6 bg-white rounded-xl shadow-sm dark:bg-gray-800">
                <h2 class="text-xl font-bold">Ringkasan Keuangan</h2>
                <div class="mt-4">
                    <p class="text-gray-500 dark:text-gray-400">Total Pendapatan ({{ $this->period }})</p>
                    <p class="text-3xl font-extrabold text-blue-600">
                        Rp {{ number_format($this->totalRevenue, 0, ',', '.') }}
                    </p>
                </div>
            </div>
            <div class="p-6 bg-white rounded-xl shadow-sm dark:bg-gray-800">
                <h2 class="text-xl font-bold">Total Keuntungan</h2>
                <div class="mt-4">
                    <p class="text-gray-500 dark:text-gray-400">Keuntungan Bersih ({{ $this->period }})</p>
                    <p class="text-3xl font-extrabold text-green-600">
                        Rp {{ number_format($this->totalProfit, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Bagian Tabel Detail --}}
        <div class="mt-6">
            <h2 class="text-xl font-bold mb-4">Detail Transaksi ({{ $this->period }})</h2>
            <div class="overflow-x-auto bg-white rounded-xl shadow-sm dark:bg-gray-800">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Tanggal</th>
                            <th scope="col" class="px-6 py-3">Pelanggan</th>
                            <th scope="col" class="px-6 py-3">Motor</th>
                            <th scope="col" class="px-6 py-3">Harga Jual</th>
                            <th scope="col" class="px-6 py-3">Keuntungan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($this->transactions as $transaction)
                            @php
                                $profit = $transaction->final_price - $transaction->motorcycle->cost_price;
                            @endphp
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50">
                                <td class="px-6 py-4">{{ $transaction->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4">{{ $transaction->customer->name }}</td>
                                <td class="px-6 py-4">{{ $transaction->motorcycle->brand }} {{ $transaction->motorcycle->model }}</td>
                                <td class="px-6 py-4 font-medium">Rp {{ number_format($transaction->final_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 font-bold text-green-600">Rp {{ number_format($profit, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Tidak ada data transaksi pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Script untuk menangani Print --}}
    @push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            @this.on('print-report', (event) => {
                // Sembunyikan elemen yang tidak perlu saat print
                const header = document.querySelector('.fi-header');
                const sidebar = document.querySelector('.fi-sidebar');
                const filters = document.querySelector('.flex.items-center.space-x-2');
                if(header) header.style.display = 'none';
                if(sidebar) sidebar.style.display = 'none';
                if(filters) filters.style.display = 'none';

                // Jalankan print
                window.print();

                // Kembalikan elemen setelah print
                if(header) header.style.display = '';
                if(sidebar) sidebar.style.display = '';
                if(filters) filters.style.display = '';
            });
        });
    </script>
    @endpush
</x-filament-panels::page>