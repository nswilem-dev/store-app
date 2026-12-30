<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            ['id' => 1, 'name' => 'iPhone 15', 'price' => 3999, 'image' => 'https://via.placeholder.com/300'],
            ['id' => 2, 'name' => 'Samsung S24', 'price' => 3499, 'image' => 'https://via.placeholder.com/300'],
            ['id' => 3, 'name' => 'Laptop HP', 'price' => 2899, 'image' => 'https://via.placeholder.com/300'],
        ];

        return view('products.index', compact('products'));
    }

   public function show($id)
{
    $products = [
        ['id' => 1, 'name' => 'iPhone 15', 'price' => 3999, 'image' => 'iphone.jpg'],
        ['id' => 2, 'name' => 'Samsung S24', 'price' => 3499, 'image' => 'samsung.jpg'],
        ['id' => 3, 'name' => 'Laptop HP', 'price' => 2899, 'image' => 'laptop.jpg'],
    ];

    $product = collect($products)->firstWhere('id', (int)$id);

    return view('products.show', compact('product'));
}
}
