<x-app-layout>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-info">
                <div class="card-header bg-info text-dark fw-bold">
                    🛒 Registrar Compra de Insumos
                </div>
                <div class="card-body">
                    <form action="{{ route('insumos.guardarCompra') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">¿Qué compraste?</label>
                            <select name="insumo_id" class="form-select" required>
                                <option value="">Selecciona el insumo...</option>
                                @foreach($insumos as $insumo)
                                    <option value="{{ $insumo->id }}">{{ $insumo->nombre }} ({{ $insumo->unidad_medida }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Cantidad que entró</label>
                                <input type="number" name="cantidad" class="form-control" step="0.01" min="0.01" placeholder="Ej. 5.5" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Costo Total ($)</label>
                                <input type="number" name="precio_compra" class="form-control" step="0.50" min="0" placeholder="Ej. 250.00" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="{{ route('insumos.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-info fw-bold">Registrar y Sumar Stock</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>