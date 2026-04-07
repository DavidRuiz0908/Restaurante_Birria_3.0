<x-app-layout>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Agregar Nuevo Platillo</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('platillos.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nombre del Platillo</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej. Plato Grande, Coca-Cola..." required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción (Opcional)</label>
                            <textarea name="descripcion" class="form-control" rows="2" placeholder="Ej. Incluye tortillas, cebolla y limón"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Categoría</label>
                                <select name="categoria_id" class="form-select" required>
                                    <option value="">Selecciona una categoría...</option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tipo de Precio</label>
                                <select name="tipo_de_precio" class="form-select" id="tipo_precio_select" required>
                                    <option value="fijo">Precio Fijo (Ej. Tacos a $20)</option>
                                    <option value="abierto">Precio Abierto (Ej. Refrescos o venta por kilo)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4" id="div_precio">
                            <label class="form-label">Precio Base ($)</label>
                            <input type="number" name="precio" class="form-control" step="0.50" min="0" placeholder="0.00">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-danger fw-bold">Gramos de Carne Estimados (Control de Inventario)</label>
                            <div class="input-group">
                                <input type="number" name="gramos_estimados" class="form-control border-danger" step="0.01" min="0" placeholder="Ej. 115 para plato chico">
                                <span class="input-group-text bg-danger text-white">g</span>
                            </div>
                            <small class="text-muted">¿Cuántos gramos de carne lleva este plato en promedio? Déjalo en 0 si es bebida o no lleva carne.</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('platillos.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success">Guardar Platillo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('tipo_precio_select').addEventListener('change', function() {
        var divPrecio = document.getElementById('div_precio');
        if(this.value === 'abierto') {
            divPrecio.style.display = 'none';
        } else {
            divPrecio.style.display = 'block';
        }
    });
</script>
</x-app-layout>