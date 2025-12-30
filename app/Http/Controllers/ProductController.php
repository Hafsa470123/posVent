<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    public function index()
    {
        $products = Product::all();
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'nullable'
        ]);
        // katdy dakchilapse de donne

        Product::create([
            'name'        => $request->name,
            'price'       => $request->price,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('products.index')
                         ->with('success', 'Produit ajouté avec succès');
    }
}
