<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'subcategory', 'stockItems.size']);

        if (auth()->check()) {
            if ($request->filled('category')) {
                $query->where('category_id', $request->integer('category'));
            }

            if ($request->filled('subcategory')) {
                $query->where('subcategory_id', $request->integer('subcategory'));
            }

            if ($request->filled('size')) {
                $sizeId = $request->integer('size');
                $query->whereHas('stockItems', function ($stock) use ($sizeId) {
                    $stock->where('size_id', $sizeId)->where('quantity', '>', 0);
                });
            }

            if ($request->filled('search')) {
                $search = '%'.trim($request->string('search')).'%';
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', $search)
                        ->orWhere('manufacturer', 'like', $search)
                        ->orWhere('description', 'like', $search);
                });
            }

            match ($request->string('sort')->toString()) {
                'name_desc' => $query->orderByDesc('name'),
                'price_asc' => $query->orderBy('price'),
                'price_desc' => $query->orderByDesc('price'),
                default => $query->orderBy('name'),
            };
        } else {
            $query->orderBy('name');
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::with(['subcategories' => fn ($subcategories) => $subcategories->orderBy('name')])
            ->orderBy('name')
            ->get();
        $sizes = Size::orderBy('value')->get();

        return view('catalog.index', compact('products', 'categories', 'sizes'));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'subcategory', 'stockItems.size']);

        return view('catalog.show', compact('product'));
    }
}
