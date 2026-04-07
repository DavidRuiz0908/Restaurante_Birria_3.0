<x-app-layout>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark fw-bold">
                    ✏️ Editar Insumo
                </div>
                <div class="card-body">
                    <form action="{{ route('insumos.update', $insumo->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nombre del Insumo</label>
                            <input type="text" name="nombre" class="form-control" value="{{ $insumo->nombre }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Unidad de Medida</label>
                            <select name="unidad_medida" class="form-select" required>
                                <option value="Kg" {{ $insumo->unidad_medida == 'Kg' ? 'selected' : '' }}>Kilogramos (Kg) - OBLIGATORIO PARA LA CARNE</option>
                                <option value="Gramos" {{ $insumo->unidad_medida == 'g' ? 'selected' : '' }}>Gramos</option>
                                <option value="Paquete" {{ $insumo->unidad_medida == 'Paquetes' ? 'selected' : '' }}>Paquete</option>
                                <option value="Piezas" {{ $insumo->unidad_medida == 'Piezas' ? 'selected' : '' }}>Piezas (pza)</option>
                                <option value="Cilindro" {{ $insumo->unidad_medida == 'Cilindro' ? 'selected' : '' }}>Cilindro (gas)</option>
                                <option value="Rollo" {{ $insumo->unidad_medida == 'Rollo' ? 'selected' : '' }}>Rollo</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Alerta de Stock Mínimo</label>
                            <input type="number" name="stock_minimo" class="form-control" step="0.1" value="{{ $insumo->stock_minimo }}" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('insumos.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-warning fw-bold">Guardar Cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>