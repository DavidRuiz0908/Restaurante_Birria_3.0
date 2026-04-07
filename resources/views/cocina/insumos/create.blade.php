<x-app-layout>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Registrar Nuevo Insumo</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('insumos.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nombre del Insumo</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej. Carne de Res, Cebolla, Limones..." required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Unidad de Medida</label>
                                <select name="unidad_medida" class="form-select" required>
                                    <option value="Kg">Kilogramos (Kg)</option>
                                    <option value="Gramos">Gramos (g)</option>
                                    <option value="Cilindro">Cilindro (Gas)</option>
                                    <option value="Paquete">Paquete</option>
                                    <option value="Rollo">Rollo</option>
                                    <option value="Piezas">Piezas (pza)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stock Mínimo (Alerta)</label>
                                <input type="number" name="stock_minimo" class="form-control" step="0.01" min="0" placeholder="Ej. 2" required>
                                <small class="text-muted">Te avisará cuando quede menos que esto.</small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Stock Inicial (¿Cuánto hay ahorita?)</label>
                            <input type="number" name="stock_inicial" class="form-control" step="0.01" min="0" placeholder="0.00">
                            <small class="text-muted">Opcional. Si ya tienes mercancía, ponla aquí para registrarla de inmediato.</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('insumos.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success">Guardar Insumo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>