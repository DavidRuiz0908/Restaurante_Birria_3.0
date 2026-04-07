<x-app-layout>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Administración del Menú</h2>
        <a href="{{ route('platillos.create') }}" class="btn btn-primary">+ Nuevo Platillo</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Tipo de Precio</th>
                            <th>Precio Base</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($platillos as $platillo)
                            <tr>
                                <td>
                                    <strong>{{ $platillo->nombre }}</strong>
                                    <div class="text-muted small">{{ $platillo->descripcion }}</div>
                                </td>
                                <td>{{ $platillo->categoria->nombre ?? 'Sin categoría' }}</td>
                                <td>
                                    @if($platillo->tipo_de_precio == 'fijo')
                                        <span class="badge bg-secondary">Fijo</span>
                                    @else
                                        <span class="badge bg-info text-dark">Abierto</span>
                                    @endif
                                </td>
                                <td>
                                    @if($platillo->tipo_de_precio == 'fijo')
                                        ${{ number_format($platillo->precio, 2) }}
                                    @else
                                        <span class="text-muted">Variable</span>
                                    @endif
                                </td>
                                <td>
                                    @if($platillo->disponible)
                                        <span class="badge bg-success">Disponible</span>
                                    @else
                                        <span class="badge bg-danger">Agotado</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('platillos.edit', $platillo->id) }}" class="btn btn-sm btn-outline-primary me-1">Editar ✏️</a>
                                    
                                    <form action="{{ route('platillos.destroy', $platillo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este platillo?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar 🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No hay platillos registrados todavía. ¡Agrega el primero!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</x-app-layout>