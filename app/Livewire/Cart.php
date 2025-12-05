<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class Cart extends Component
{
    public $cart = [];
    public $total = 0;

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $this->cart = session()->get('cart', []);
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total = 0;
        foreach ($this->cart as $item) {
            $product = Product::find($item['id']);
            if ($product) {
                $this->total += $product->price * $item['quantity'];
            }
        }
    }

    public function addToCart($productId)
    {
        $product = Product::find($productId);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
        } else {
            $cart[$productId] = [
                'id' => $productId,
                'quantity' => 1
            ];
        }

        session()->put('cart', $cart);
        $this->loadCart();
    }

    public function removeFromCart($productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
            $this->loadCart();
        }
    }

    public function updateQuantity($productId, $quantity)
    {
        if ($quantity < 1) {
            $this->removeFromCart($productId);
            return;
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            session()->put('cart', $cart);
            $this->loadCart();
        }
    }

    public function clearCart()
    {
        session()->forget('cart');
        $this->loadCart();
    }

    public function render()
    {
        $cartItems = [];
        foreach ($this->cart as $item) {
            $product = Product::find($item['id']);
            if ($product) {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity']
                ];
            }
        }

        return view('livewire.cart', [
            'cartItems' => $cartItems
        ]);
    }
}
