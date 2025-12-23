@extends('layouts.app')

@section('title', 'Detalles de la Categoría')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Detalles de la Categoría</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-muted">Nombre</h6>
                        <p class="h5">{{ $category->nombre }}</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-muted">Descripción</h6>
                        <p>{{ $category->descripcion ?? 'Sin descripción' }}</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-muted">Productos Asociados</h6>
                        <p>
                            <span class="badge bg-info">{{ $category->products()->count() }} producto(s)</span>
                        </p>
                    </div>
                </div>

                @if($category->products->count() > 0)
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-muted">Lista de Productos</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Precio</th>
                                            <th>Stock</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($category->products as $product)
                                            <tr>
                                                <td><a href="{{ route('productos.show', ['producto' => $product->id]) }}">{{ $product->nombre }}</a></td>
                                                <td>${{ number_format($product->precio, 2) }}</td>
                                                <td>{{ $product->stock }}</td>
                                                <td>
                                                    <span class="badge badge-status-{{ $product->estado }}">
                                                        {{ ucfirst($product->estado) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('productos.edit', ['producto' => $product->id]) }}" class="btn btn-sm btn-warning" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                <hr>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('categorias.edit', ['categoria' => $category->id]) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Editar Categoría
                    </a>
                    @if($category->products()->count() == 0)
                        <form action="{{ route('categorias.destroy', ['categoria' => $category->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta categoría?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Eliminar Categoría
                            </button>
                        </form>
                    @else
                        <button type="button" class="btn btn-danger" disabled title="No se puede eliminar. Existen productos asignados.">
                            <i class="bi bi-trash"></i> Eliminar Categoría
                        </button>
                    @endif
                    <a href="{{ route('categorias.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
