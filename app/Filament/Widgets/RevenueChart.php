<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use App\Models\TransactionItems;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class RevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Pendapatan Per Bulan';

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        // Ambil semua transaksi yang settled
        $transactionIds = Transaction::where('payment_status', 'settled')->pluck('id');

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = date('F', mktime(0, 0, 0, $i, 1));

            $total = TransactionItems::whereIn('transaction_id', $transactionIds)
                ->whereMonth('created_at', $i)
                ->whereYear('created_at', now()->year)
                ->sum(DB::raw('quantity * price'));

            $data[] = $total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan',
                    'data' => $data,
                    'backgroundColor' => '#facc15', // kuning biar match dengan tema
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // bisa diganti 'line' kalau mau grafik garis
    }
}
