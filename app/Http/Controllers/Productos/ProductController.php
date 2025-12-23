<?php

namespace App\Http\Controllers\Productos;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index()
    {
        try {
            if (!Schema::hasTable('products')) {
                return view('productos.index', [
                    'products' => new LengthAwarePaginator([], 0, 10, 1, ['path' => request()->url()]),
                    'message' => 'Tabla de productos no existe. Ejecuta: php artisan migrate'
                ]);
            }
            $products = Product::with('category')->paginate(10);
            return view('productos.index', compact('products'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cargar productos: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        try {
            if (!Schema::hasTable('categories')) {
                return view('productos.create', [
                    'categories' => collect([]),
                    'message' => 'Tabla de categorías no existe. Ejecuta: php artisan migrate'
                ]);
            }
            $categories = Category::all();
            return view('productos.create', compact('categories'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        try {
            if (!Schema::hasTable('products') || !Schema::hasTable('categories')) {
                return back()->with('error', 'Base de datos no inicializada. Ejecuta: php artisan migrate');
            }

            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'precio' => 'required|numeric|min:0.01',
                'stock' => 'required|integer|min:0',
                'estado' => 'required|in:activo,inactivo',
                'category_id' => 'required|exists:categories,id',
            ], [
                'nombre.required' => 'El nombre del producto es obligatorio',
                'precio.required' => 'El precio es obligatorio',
                'precio.numeric' => 'El precio debe ser un número',
                'stock.required' => 'El stock es obligatorio',
                'stock.integer' => 'El stock debe ser un número entero',
                'category_id.required' => 'La categoría es obligatoria',
                'category_id.exists' => 'La categoría seleccionada no existe',
            ]);

            Product::create($validated);
            return redirect()->route('productos.index')->with('success', 'Producto creado correctamente');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear producto: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        try {
            return view('productos.show', compact('product'));
        } catch (\Exception $e) {
            return back()->with('error', 'Producto no encontrado');
        }
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        try {
            if (!Schema::hasTable('categories')) {
                return view('productos.edit', [
                    'product' => $product,
                    'categories' => collect([]),
                    'message' => 'Tabla de categorías no existe'
                ]);
            }
            $categories = Category::all();
            return view('productos.edit', compact('product', 'categories'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'precio' => 'required|numeric|min:0.01',
                'stock' => 'required|integer|min:0',
                'estado' => 'required|in:activo,inactivo',
                'category_id' => 'required|exists:categories,id',
            ], [
                'nombre.required' => 'El nombre del producto es obligatorio',
                'precio.required' => 'El precio es obligatorio',
                'precio.numeric' => 'El precio debe ser un número',
                'stock.required' => 'El stock es obligatorio',
                'stock.integer' => 'El stock debe ser un número entero',
                'category_id.required' => 'La categoría es obligatoria',
                'category_id.exists' => 'La categoría seleccionada no existe',
            ]);

            $product->update($validated);
            return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar producto: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        try {
            $product->delete();
            return redirect()->route('productos.index')->with('success', 'Producto eliminado correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar producto: ' . $e->getMessage());
        }
    }
}
