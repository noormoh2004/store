<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $categoryId = $request->query('category_id');

        $products = Product::query()
            ->when($categoryId && $categoryId !== 'all', function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->get();

        return view('layout.home.index', compact('products', 'categories', 'categoryId'));
    }
}
