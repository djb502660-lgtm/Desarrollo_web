@extends('layouts.app')

@section('title', 'Detalles del Usuario')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-person-circle"></i> Detalles del Usuario</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-muted">Nombre Completo</h6>
                        <p class="h5">{{ $user->name }}</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-muted">Email</h6>
                        <p class="mb-0">
                            <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                        </p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Fecha de Registro</h6>
                        <p class="mb-0">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Última Actualización</h6>
                        <p class="mb-0">{{ $user->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <hr>

                <div class="d-flex gap-2 mt-4">
                    @if(auth()->id() !== $user->id)
                        <form action="{{ route('usuarios.destroy', ['usuario' => $user->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Eliminar Usuario
                            </button>
                        </form>
                    @else
                        <button type="button" class="btn btn-danger" disabled title="No puedes eliminar tu propia cuenta.">
                            <i class="bi bi-trash"></i> Eliminar Usuario
                        </button>
                    @endif
                    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
