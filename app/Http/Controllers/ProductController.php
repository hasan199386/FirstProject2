<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index',['products'=> $products]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        Product::create($request->only('name', 'price', 'quantity'));

        return redirect()->route('products.index')
                         ->with('success', 'تم إنشاء المنتج بنجاح');
    }

    public function edit(Product $product)
    {
        return view('products.edit', ['product'=> $product]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->only('name', 'price', 'quantity'));

        return redirect()->route('products.index')
                         ->with('success', 'تم تعديل المنتج بنجاح');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'تم حذف المنتج بنجاح');
    }
}
