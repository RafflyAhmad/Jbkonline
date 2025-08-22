<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function HomePage ()
    {
        $categories = \App\Models\Category::all();
        $categoryId = request('category');
        if ($categoryId) {
            $products = \App\Models\Product::with('category')->where('category_id', $categoryId)->get();
        } else {
            $products = \App\Models\Product::with('category')->get(); // tampilkan semua produk
        }
        return view('home.home', compact('categories', 'products'));
    }

    public function ProductsPage ()
    {
        return view('layouts.master');
    }
}
