<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class ProductList extends Component
{
    public $products;
    
    public function mount()
    {
        $this->products = Product::all();
    }
    
    public function addToCart($productId)
    {
        $this->dispatch('addToCart', $productId)->to(Cart::class);
    }
    
    public function render()
    {
        return view('livewire.product-list');
    }
}