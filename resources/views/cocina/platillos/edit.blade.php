<x-app-layout>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white fw-bold">
                    ✏️ Editar Platillo: {{ $platillo->nombre }}
                </div>
                <div class="card-body">
                    <form action="{{ route('platillos.update', $platillo->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nombre del Platillo</label>
                            <input type="text" name="nombre" class="form-control" value="{{ $platillo->nombre }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="2">{{ $platillo->descripcion }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Categoría</label>
                                <select name="categoria_id" class="form-select" required>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" {{ $platillo->categoria_id == $categoria->id ? 'selected' : '' }}>
                                            {{ $categoria->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tipo de Precio</label>
                                <select name="tipo_de_precio" class="form-select" id="tipo_precio_select" required>
                                    <option value="fijo" {{ $platillo->tipo_de_precio == 'fijo' ? 'selected' : '' }}>Precio Fijo</option>
                                    <option value="abierto" {{ $platillo->tipo_de_precio == 'abierto' ? 'selected' : '' }}>Precio Abierto</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4" id="div_precio" style="{{ $platillo->tipo_de_precio == 'abierto' ? 'display: none;' : '' }}">
                            <label class="form-label">Precio Base ($)</label>
                            <input type="number" name="precio" class="form-control" step="0.50" min="0" value="{{ $platillo->precio }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-danger fw-bold">Gramos de Carne Estimados</label>
                            <div class="input-group">
                                <input type="number" name="gramos_estimados" class="form-control border-danger" step="0.01" min="0" value="{{ $platillo->gramos_estimados }}">
                                <span class="input-group-text bg-danger text-white">g</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('platillos.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary fw-bold">Guardar Cambios</button>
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