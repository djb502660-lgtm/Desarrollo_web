<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Verificar existencia de tablas antes de consultar para evitar errores
        $totalUsers = Schema::hasTable('users') ? User::count() : 0;
        $totalProducts = Schema::hasTable('products') ? Product::count() : 0;
        $totalCategories = Schema::hasTable('categories') ? Category::count() : 0;
        $lowStockProducts = Schema::hasTable('products') ? Product::where('stock', '<', 10)->count() : 0;

        if (Schema::hasTable('users')) {
            $users = User::paginate(10);
        } else {
            // Crear paginador vacío para que la vista pueda usar ->links() sin errores
            $users = new LengthAwarePaginator([], 0, 10, 1, ['path' => request()->url()]);
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'totalCategories',
            'lowStockProducts',
            'users'
        ));
    }
}
