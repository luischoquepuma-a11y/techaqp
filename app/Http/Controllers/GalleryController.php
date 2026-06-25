<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            $products = Product::query()
                ->fromRaw(
                    'filter_products(?, ?, ?) as products',
                    [
                        $request->filled('search') ? $request->string('search')->toString() : null,
                        $request->filled('category_id') ? $request->integer('category_id') : null,
                        $request->filled('order') ? $request->string('order')->toString() : null,
                    ]
                )
                ->with('category')
                ->paginate(12);
        } else {
            $query = Product::with('category');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            if ($request->filled('order')) {
                switch ($request->order) {
                    case 'name_asc':
                        $query->orderBy('name', 'asc');
                        break;
                    case 'name_desc':
                        $query->orderBy('name', 'desc');
                        break;
                    case 'cost_asc':
                        $query->orderBy('cost', 'asc');
                        break;
                    case 'cost_desc':
                        $query->orderBy('cost', 'desc');
                        break;
                    default:
                        $query->latest();
                }
            } else {
                $query->latest();
            }

            $products = $query->paginate(12);
        }

        $categories = Category::all();
        $featuredProduct = Product::where('is_featured', true)->first()
            ?? Product::whereNotNull('image')->latest()->first()
            ?? Product::latest()->first();

        return view('gallery.index', compact('products', 'categories', 'featuredProduct'));
    }
}
