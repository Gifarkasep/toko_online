<?php

namespace App\Livewire\Pages;

use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Transaction;

class PaymentSuccessPage extends Component
{
    public $transactionCode;
    public $transaction;

    public function mount($transactionCode = null)
    {
        $this->transactionCode = $transactionCode;

        // Ambil data transaksi berdasarkan kode
        $this->transaction = Transaction::where('code', $this->transactionCode)->first();

        // Hapus session terkait
        session()->forget([
            'name', 'phone', 'external_id', 'has_unpaid_transaction',
            'cart_items', 'payment_token', 'table_number'
        ]);
        session()->save();
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('payment.success', [
            'transaction' => $this->transaction,
            'transactionCode' => $this->transactionCode,
        ]);
    }
}
