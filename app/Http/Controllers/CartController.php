<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        
        $items = [];
        $total = 0;
        
        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product) {
                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'total' => $product->price * $quantity
                ];
                $total += $product->price * $quantity;
            }
        }
        
        return view('cart', ['items' => $items, 'total' => $total]);
    }
    
    public function add($productId)
    {
        $cart = session('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]++;
        } else {
            $cart[$productId] = 1;
        }
        
        session(['cart' => $cart]);
        
        return redirect('/')->with('message', 'Добавлено!');
    }
    
    public function remove($productId)
    {
        $cart = session('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
        }
        
        session(['cart' => $cart]);
        
        return redirect('/cart')->with('message', 'Удалено!');
    }
    
    public function clear()
    {
        session()->forget('cart');
        return redirect('/cart')->with('message', 'Корзина очищена!');
    }
}