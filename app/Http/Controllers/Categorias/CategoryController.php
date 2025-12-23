<?php

namespace App\Http\Controllers\Categorias;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index()
    {
        try {
            if (!Schema::hasTable('categories')) {
                return view('categorias.index', [
                    'categories' => new LengthAwarePaginator([], 0, 10, 1, ['path' => request()->url()]),
                    'message' => 'Tabla de categorías no existe. Ejecuta: php artisan migrate'
                ]);
            }
            $categories = Category::withCount('products')->paginate(10);
            return view('categorias.index', compact('categories'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cargar categorías: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('categorias.create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        try {
            if (!Schema::hasTable('categories')) {
                return back()->with('error', 'Base de datos no inicializada. Ejecuta: php artisan migrate');
            }

            $validated = $request->validate([
                'nombre' => 'required|string|max:255|unique:categories',
                'descripcion' => 'nullable|string',
            ], [
                'nombre.required' => 'El nombre de la categoría es obligatorio',
                'nombre.unique' => 'Esta categoría ya existe',
                'descripcion.string' => 'La descripción debe ser un texto válido',
            ]);

            Category::create($validated);
            return redirect()->route('categorias.index')->with('success', 'Categoría creada correctamente');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear categoría: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified category.
     */
    public function show(Category $category)
    {
        try {
            $category->load('products');
            return view('categorias.show', compact('category'));
        } catch (\Exception $e) {
            return back()->with('error', 'Categoría no encontrada');
        }
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        return view('categorias.edit', compact('category'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255|unique:categories,nombre,' . $category->id,
                'descripcion' => 'nullable|string',
            ], [
                'nombre.required' => 'El nombre de la categoría es obligatorio',
                'nombre.unique' => 'Esta categoría ya existe',
                'descripcion.string' => 'La descripción debe ser un texto válido',
            ]);

            $category->update($validated);
            return redirect()->route('categorias.index')->with('success', 'Categoría actualizada correctamente');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar categoría: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category)
    {
        try {
            if ($category->products()->count() > 0) {
                return redirect()->route('categorias.index')->with('error', 'No se puede eliminar una categoría que tiene productos');
            }

            $category->delete();
            return redirect()->route('categorias.index')->with('success', 'Categoría eliminada correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar categoría: ' . $e->getMessage());
        }
    }
}
