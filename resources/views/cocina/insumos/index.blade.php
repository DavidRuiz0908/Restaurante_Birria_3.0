<x-app-layout>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Control de Inventario</h2>
        <div>
            <a href="{{ route('insumos.comprar') }}" class="btn btn-info fw-bold me-2">🛒 Registrar Compra</a>
            <a href="{{ route('insumos.create') }}" class="btn btn-success">+ Nuevo Insumo</a>
        </div>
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
                            <th>Insumo</th>
                            <th>Stock Actual</th>
                            <th>Unidad</th>
                            <th>Estado</th>
                            <th>Acciones</th> </tr>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($insumos as $insumo)
                            <tr>
                                <td><strong>{{ $insumo->nombre }}</strong></td>
                                <td class="fs-5 fw-bold">{{ $insumo->stock_actual }}</td>
                                <td>{{ $insumo->unidad_medida }}</td>
                                <td>
                                    @if($insumo->stock_actual <= 0)
                                        <span class="badge bg-danger">Agotado</span>
                                    @elseif($insumo->stock_actual <= $insumo->stock_minimo)
                                        <span class="badge bg-warning text-dark">Por agotarse</span>
                                    @else
                                        <span class="badge bg-success">Bien</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        @if($insumo->stock_actual > 0)
                                            <form action="{{ route('insumos.reset', $insumo->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres poner el stock a 0?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Limpiar">🧹</button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('insumos.edit', $insumo->id) }}" class="btn btn-sm btn-outline-primary" title="Editar">✏️</a>
                                        
                                        <form action="{{ route('insumos.destroy', $insumo->id) }}" method="POST" onsubmit="return confirm('¿Peligro: Seguro que quieres eliminar este insumo por completo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No tienes insumos registrados. ¡Agrega el primero!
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