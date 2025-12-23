@extends('layouts.app')

@section('title', 'Detalles del Producto')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Detalles del Producto</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Nombre</h6>
                        <p class="h5">{{ $product->nombre }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Categoría</h6>
                        <p class="h5">{{ $product->category->nombre ?? 'Sin categoría' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Precio</h6>
                        <p class="h5 text-success">${{ number_format($product->precio, 2) }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Stock</h6>
                        <p class="h5">
                            <span class="badge @if($product->stock > 10) bg-success @elseif($product->stock > 0) bg-warning @else bg-danger @endif">
                                {{ $product->stock }} unidades
                            </span>
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Estado</h6>
                        <p>
                            <span class="badge badge-status-{{ $product->estado }}">
                                {{ ucfirst($product->estado) }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Creado</h6>
                        <p class="mb-0">{{ $product->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">Última actualización</h6>
                        <p class="mb-0">{{ $product->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <hr>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('productos.edit', ['producto' => $product->id]) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Editar Producto
                    </a>
                    <form action="{{ route('productos.destroy', ['producto' => $product->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Eliminar Producto
                        </button>
                    </form>
                    <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
