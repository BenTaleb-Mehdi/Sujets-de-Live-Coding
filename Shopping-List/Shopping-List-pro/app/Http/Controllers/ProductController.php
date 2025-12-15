<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    public function index()
    {
        $products = products::all();
        return view('products.index', compact('products'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer',
        ]);

        products::create([
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
        ]);

        return redirect()->route('products.index');
    }

 
    public function destroy(products $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}
