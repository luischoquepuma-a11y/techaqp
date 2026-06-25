<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0|max:99999999.99',
            'stock' => 'required|integer|min:0|max:2147483647',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_featured' => 'sometimes|boolean',
        ]);

        $data = collect($validated)->except('image')->all();
        $shouldFeature = $request->boolean('is_featured');
        $newImagePath = null;

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('products', 'public');
        }

        try {
            DB::transaction(function () use ($data, $newImagePath, $shouldFeature) {
                if (DB::connection()->getDriverName() === 'pgsql') {
                    DB::statement(
                        'CALL create_product(?, ?, ?, ?, ?, ?, ?)',
                        [
                            $data['name'],
                            $data['cost'],
                            $data['stock'],
                            $data['category_id'],
                            $newImagePath,
                            $data['description'] ?? null,
                            $shouldFeature,
                        ]
                    );

                    return;
                }

                $product = Product::create([
                    ...$data,
                    'image' => $newImagePath,
                    'is_featured' => false,
                ]);

                if ($shouldFeature) {
                    $this->setFeaturedProduct($product);
                }
            });
        } catch (Throwable $exception) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            $this->throwProductException($exception);
        }

        return redirect()->route('products.index')->with('success', 'Producto creado exitosamente.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0|max:99999999.99',
            'stock' => 'required|integer|min:0|max:2147483647',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_featured' => 'sometimes|boolean',
        ]);

        $data = collect($validated)->except('image')->all();
        $shouldFeature = $request->boolean('is_featured');
        $oldImagePath = $product->image;
        $newImagePath = null;
        $imagePath = $oldImagePath;

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('products', 'public');
            $imagePath = $newImagePath;
        }

        try {
            DB::transaction(function () use ($data, $product, $imagePath, $shouldFeature) {
                if (DB::connection()->getDriverName() === 'pgsql') {
                    DB::statement(
                        'CALL update_product(?, ?, ?, ?, ?, ?, ?, ?)',
                        [
                            $product->getKey(),
                            $data['name'],
                            $data['cost'],
                            $data['stock'],
                            $data['category_id'],
                            $imagePath,
                            $data['description'] ?? null,
                            $shouldFeature,
                        ]
                    );

                    return;
                }

                $product->update([
                    ...$data,
                    'image' => $imagePath,
                    'is_featured' => $shouldFeature ? $product->is_featured : false,
                ]);

                if ($shouldFeature) {
                    $this->setFeaturedProduct($product);
                }
            });
        } catch (Throwable $exception) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            $this->throwProductException($exception);
        }

        if ($newImagePath && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('products.index')->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(Product $product)
    {
        $wasFeatured = $product->is_featured;

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        if ($wasFeatured) {
            $replacement = Product::whereNotNull('image')->latest()->first()
                ?? Product::latest()->first();

            if ($replacement) {
                $this->setFeaturedProduct($replacement);
            }
        }

        return redirect()->route('products.index')->with('success', 'Producto eliminado exitosamente.');
    }

    public function feature(Product $product)
    {
        DB::transaction(function () use ($product) {
            $this->setFeaturedProduct($product);
        });

        return redirect()
            ->route('products.index')
            ->with('success', "{$product->name} ahora se muestra en la portada de la tienda.");
    }

    private function setFeaturedProduct(Product $product): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('CALL set_featured_product(?)', [$product->getKey()]);

            return;
        }

        Product::where('is_featured', true)
            ->whereKeyNot($product->getKey())
            ->update(['is_featured' => false]);

        $product->update(['is_featured' => true]);
    }

    private function throwProductException(Throwable $exception): never
    {
        if (!$exception instanceof QueryException) {
            throw $exception;
        }

        $databaseMessage = $exception->getPrevious()?->getMessage() ?? $exception->getMessage();
        $messages = [
            'PRODUCT_NAME_REQUIRED' => ['name' => 'El nombre del producto es obligatorio.'],
            'PRODUCT_NAME_TOO_LONG' => ['name' => 'El nombre no puede superar los 255 caracteres.'],
            'PRODUCT_COST_NEGATIVE' => ['cost' => 'El precio no puede ser negativo.'],
            'PRODUCT_COST_OUT_OF_RANGE' => ['cost' => 'El precio supera el máximo permitido.'],
            'PRODUCT_STOCK_NEGATIVE' => ['stock' => 'El stock no puede ser negativo.'],
            'PRODUCT_STOCK_OUT_OF_RANGE' => ['stock' => 'El stock supera el máximo permitido.'],
            'PRODUCT_CATEGORY_NOT_FOUND' => ['category_id' => 'La categoría seleccionada ya no existe.'],
            'PRODUCT_IMAGE_PATH_TOO_LONG' => ['image' => 'La ruta de la imagen supera el máximo permitido.'],
            'PRODUCT_NOT_FOUND' => ['product' => 'El producto ya no existe.'],
        ];

        foreach ($messages as $marker => $validationMessage) {
            if (str_contains($databaseMessage, $marker)) {
                throw ValidationException::withMessages($validationMessage);
            }
        }

        throw $exception;
    }
}
