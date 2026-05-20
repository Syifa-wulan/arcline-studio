<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $r)
    {
        Product::create($r->all());

        return redirect('/admin/products');
    }

    public function edit(int $id)
    {
        $product = Product::findOrFail($id);

        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $r, int $id)
    {
        Product::findOrFail($id)->update($r->all());

        return redirect('/admin/products');
    }

    public function destroy(int $id)
    {
        Product::destroy($id);

        return back();
    }
}