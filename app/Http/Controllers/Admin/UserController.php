<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        try {
            if (!Schema::hasTable('users')) {
                return view('admin.usuarios.index', [
                    'users' => new LengthAwarePaginator([], 0, 10, 1, ['path' => request()->url()]),
                    'message' => 'Tabla de usuarios no existe'
                ]);
            }
            $users = User::paginate(10);
            return view('admin.usuarios.index', compact('users'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cargar usuarios: ' . $e->getMessage());
        }
    }

    /**
     * Show user details.
     */
    public function show(User $user)
    {
        try {
            return view('admin.usuarios.show', compact('user'));
        } catch (\Exception $e) {
            return back()->with('error', 'Usuario no encontrado');
        }
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user)
    {
        try {
            if ($user->id === auth()->id()) {
                return redirect()->back()->with('error', 'No puedes eliminar tu propia cuenta');
            }

            $user->delete();
            return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar usuario: ' . $e->getMessage());
        }
    }
}
