<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Season;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(6);
        return view('index', compact('products'));
    }

    public function show($productId)
    {
        $product = Product::with('seasons')->findOrFail($productId);
        $seasons = Season::all();
        return view('detail', compact('product', 'seasons'));
    }

    public function edit($productId)
    {
        // 更新対象の商品データと、選択肢となる季節データを取得してビューに渡す
        $product = Product::with('seasons')->findOrFail($productId);
        $seasons = Season::all();
        return view('update', compact('product', 'seasons'));
    }
    public function create()
    {
        $seasons = Season::all();
        return view('register', compact('seasons'));
    }

    public function store(ProductRequest $request)
    {
        $productData = $request->only(['name', 'price', 'description']);
        if ($request->hasFile('image')) {
            $productData['image'] = $request->file('image')->store('fruits-img', 'public');
        }
        $product = Product::create($productData);
        $product->seasons()->attach($request->seasons);
        return redirect('/products');
    }

    public function update(ProductRequest $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $updateData = $request->only(['name', 'price', 'description']);
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $updateData['image'] = $request->file('image')->store('fruits-img', 'public');
        }
        $product->update($updateData);
        $product->seasons()->sync($request->seasons);
        return redirect('/products');
    }

    public function destroy($productId)
    {
        $product = Product::findOrFail($productId);
        $product->seasons()->detach();
        $product->delete();
        return redirect('/products');
    }

    public function search(Request $request)
    {
        $query = Product::query();
        if ($request->filled('name')) {
            $query->where('name', 'LIKE', '%' . $request->name . '%');
        }
        if ($request->sort === 'high') {
            $query->orderBy('price', 'desc');
        } elseif ($request->sort === 'low') {
            $query->orderBy('price', 'asc');
        }
        $products = $query->paginate(6);
        return view('search', compact('products'));
    }
}
