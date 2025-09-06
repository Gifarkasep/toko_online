<?php

namespace App\Livewire\Pages;

use App\Livewire\Traits\CartManagement;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Session;
use Livewire\Component;

class CheckoutPage extends Component
{
    use CartManagement;

    public $name;
    public $phone;
    #[Session(key: 'table_number')]
    public $tableNumber;
    #[Session(key: 'has_unpaid_transaction')]
    public $hasUnpaidTransaction;
    #[Session(key: 'cart_items')]
    public $cartItems = [];

    public $title = "All Foods";

    public $total;
    public $subtotal;

    #[On('saved-user-info')]
    public function mount()
    {
        $this->name = session('name', '');
        $this->phone = session('phone', '');

        // Cek table_number wajib ada
        if (!session()->has('table_number')) {
            return redirect()->route('product.scan');
        }

        if (empty($this->cartItems)) {
            return redirect()->route('product.cart');
        }

        // Hitung harga diskon jika belum ada di cartItems
        $this->cartItems = collect($this->cartItems)->map(function ($item) {
            if (!isset($item['price_afterdiscount']) && !empty($item['is_promo'])) {
                $discountAmount = $item['price'] * ($item['percent'] / 100);
                $item['price_afterdiscount'] = $item['price'] - $discountAmount;
            }
            return $item;
        })->toArray();

        $this->updateTotals();
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('payment.checkout');
    }
}
