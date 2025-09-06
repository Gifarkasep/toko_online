<?php

namespace App\Livewire\Pages;

use App\Livewire\Traits\CategoryFilterTrait;
use App\Models\Category;
use App\Models\Foods;
use Livewire\Attributes\Layout;
use Livewire\Component;

class AllFoodPage extends Component
{
    use CategoryFilterTrait;

    public $categories;
    public $selectedCategories = [];
    public $items;
    public $title = "All Foods";

    public function mount(Foods $foods)
    {
        $this->categories = Category::all();
        $this->items = $foods->getAllFoods();

        // Loop melalui setiap item makanan untuk menghitung harga setelah diskon
        foreach ($this->items as $food) {
            // Periksa jika item adalah promo
            if ($food->is_promo) {
                // Hitung jumlah diskon
                $discountAmount = $food->price * ($food->percent / 100);
                // Tambahkan properti baru 'price_afterdiscount'
                $food->price_afterdiscount = $food->price - $discountAmount;
            }
        }
    }

    #[Layout('components.layouts.page')]
    public function render()
    {
        $filteredProducts = $this->getFilteredItems();

        return view('product.all-food', [
            'filteredProducts' => $filteredProducts,
        ]);
    }
}