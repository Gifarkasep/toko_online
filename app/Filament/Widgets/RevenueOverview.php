<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use App\Models\TransactionItems;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RevenueOverview extends BaseWidget
{
    protected function getCards(): array
    {
        // Ambil semua transaction_id yang payment_status = settled
        $transactionIds = Transaction::where('payment_status', 'settled')->pluck('id');

        // Query ke transaction_items pakai transaction_id yang settled
        $query = TransactionItems::whereIn('transaction_id', $transactionIds);

        // Hari ini
        $today = (clone $query)
            ->whereDate('created_at', Carbon::today())
            ->sum(DB::raw('quantity * price'));

        // Minggu ini
        $thisWeek = (clone $query)
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->sum(DB::raw('quantity * price'));

        // Bulan ini
        $thisMonth = (clone $query)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum(DB::raw('quantity * price'));

        // Tahun ini
        $thisYear = (clone $query)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum(DB::raw('quantity * price'));

        return [
            Card::make('Hari Ini', "Rp " . number_format($today ?? 0, 0, ',', '.')),
            Card::make('Minggu Ini', "Rp " . number_format($thisWeek ?? 0, 0, ',', '.')),
            Card::make('Bulan Ini', "Rp " . number_format($thisMonth ?? 0, 0, ',', '.')),
            Card::make('Tahun Ini', "Rp " . number_format($thisYear ?? 0, 0, ',', '.')),
        ];
    }
}
