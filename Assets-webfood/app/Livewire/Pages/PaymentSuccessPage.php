<?php

namespace App\Livewire\Pages;

use Livewire\Attributes\Layout;
use Livewire\Component;

class PaymentSuccessPage extends Component
{
    // Properti ini akan secara otomatis diisi dari parameter URL {transactionId}
    public $transactionId;

    public function mount($transactionId = null)
    {
        $this->transactionId = $transactionId;

        // Hapus semua session yang terkait dengan transaksi
        // Kita tidak akan melakukan pengecekan di sini lagi
        // Pengecekan dan redirect akan dilakukan di Blade view
        session()->forget(['name', 'phone', 'external_id', 'has_unpaid_transaction', 'cart_items', 'payment_token', 'table_number']);
        session()->save();
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('payment.success');
    }
}
