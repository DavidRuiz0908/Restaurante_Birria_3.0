<x-app-layout>
<div class="container py-4">
    <h1 class="text-center mb-4">Nuestro Menú</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @foreach($categorias as $categoria)
        <h3 class="mt-4 border-bottom pb-2">{{ $categoria->nombre }}</h3>
        <div class="row">
            @foreach($categoria->platillos as $platillo)
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $platillo->nombre }}</h5>
                            
                            @if($platillo->descripcion)
                                <p class="card-text text-muted small">{{ $platillo->descripcion }}</p>
                            @endif

                            <form action="{{ url('/carrito/agregar/'.$platillo->id) }}" method="POST">
                                @csrf
                                
                                @if($platillo->tipo_de_precio == 'abierto')
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="precio_personalizado" class="form-control" placeholder="Monto" required min="1" step="0.50">
                                    </div>
                                @else
                                    <p class="card-text text-success fw-bold fs-5">${{ $platillo->precio }}</p>
                                @endif

                                <button type="submit" class="btn btn-outline-primary w-100">Agregar al Pedido</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
</x-app-layout>