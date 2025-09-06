<?php

namespace App\Livewire\Traits;

trait CartManagement
{

    public function increment($index)
    {
        $this->cartItems[$index]['quantity']++;
        $this->hasUnpaidTransaction = false;
        $this->updateTotals();
    }

    public function decrement($index)
    {
        if ($this->cartItems[$index]['quantity'] > 1) {
            $this->cartItems[$index]['quantity']--;
        }
        $this->hasUnpaidTransaction = false;
        $this->updateTotals();
    }

    // app/Livewire/Traits/CartManagement.php

    public function updateTotals()
    {
        $this->subtotal = array_sum(array_map(function ($item) {
            $price = $item['price_afterdiscount'] ?? $item['price']; // Kode ini harusnya sudah benar
            return $price * $item['quantity'];
        }, $this->cartItems));

        $this->total = $this->subtotal;
    }
}
