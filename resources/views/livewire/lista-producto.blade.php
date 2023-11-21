<div class="row">

    <div class="col-12">
        <div class="filter cm-content-box box-primary">
            <div class="content-title">
                <div class="cpa">
                    <i class="fa-sharp fa-solid fa-filter me-2"></i>Filtrar
                </div>
                <div class="tools">
                    <a href="javascript:void(0);" class="expand SlideToolHeader"><i class="fal fa-angle-down"></i></a>
                </div>
            </div>
            <div class="cm-content-body form excerpt">
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-3 col-sm-6">
                            <input type="text" class="form-control mb-xl-0 mb-3" id="exampleFormControlInput1" placeholder="Búsqueda" wire:model="fBusqueda">
                        </div>
                        <div class="col-xl-3  col-sm-6 mb-3 mb-xl-0">
                            <select class="form-control default-select dashboard-select-2 h-auto wide" aria-label="Default select example" wire:model="fEstado">
                                <option selected>Estado</option>
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                        {{-- <div class="col-xl-3 col-sm-6">
                             <input class="form-control mb-xl-0 mb-3" type="text" id="datepicker">
                        </div> --}}
                        <div class="col-xl-3 col-sm-6">
                            {{-- <button wire:click="filter_list" class="btn btn-info" title="Click here to Search" type="button"><i class="fa fa-search me-1"></i>Filtrar</button> --}}
                            <button wire:click="rFiltros" class="btn btn-danger light" title="Click here to remove filter" type="button">Remover filtros</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h1>Productos</h1>
                <!-- El resto del contenido de tu página aquí -->

                <!-- Mensajes de sesión -->
                @if(session()->has('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif
            </div>

            <div class="card-body">
                <!-- Botón para crear nueva categoría -->
                <a wire:click="create" href="/nuevo-producto" class="btn btn-primary">Crear Nuevo Producto</a>

                <div class="table-responsive">
                    <!-- Tabla de categorías -->
                    <table class="table"  >
                        <!-- ... cabezal de la tabla ... -->
                        <thead>
                            <tr>
                                <th>Imagen</th>

                                <th>Nombre</th>

                                <th>Código</th>

                                <th>Precio</th>

                                <th>Categoria</th>

                                <th>Marca</th>

                                <th>Estado</th>

                                <th>Acciones</th>

                            </tr>
                        </thead>

                        <tbody >
                            @foreach($productos as $producto)
                            <tr>
                                <!-- ... datos de la categoría ... -->

                                <td> <img src="{{$url.$producto->imagen}}" alt="" class="avatar avatar-md"> </td>

                                <td>{{$producto->nombre}}</td>

                                <td>{{$producto->codigo}}</td>

                                <td>{{$producto->precio}}</td>

                                <td>{{$producto->categoria->categoria}}</td>

                                <td>{{$producto->marca->marca}}</td>


                                <td>

                                    @if ($producto->estado == 1)
                                        <span class="badge badge-success light border-0">ACTIVO</span>
                                    @else
                                        <span class="badge badge-danger light border-0">INACTIVO</span>

                                    @endif


                                </td>

                                <td>

                                    {{-- BOTONES CON ICONOS PARA ACTIALIZAR Y ACTIVAR O DESACTIVAR --}}
                                    <button wire:click="verDetalle({{ $producto->id }})" class="btn btn-warning" title="Ver detalles"><i class="fa fa-eye"></i></button>

                                    <a href="/nuevo-producto?productoId={{$producto->id}}" class="btn btn-primary" title="Editar"><i class="fa fa-pencil"></i></a>

                                    @if ($producto->estado == 1)
                                        <button wire:click="estado({{ $producto->id }})" class="btn btn-danger" title="Desactivar"><i class="fa fa-times"></i></button>
                                    @else
                                        <button wire:click="estado({{ $producto->id }})" class="btn btn-success" title="Activar"><i class="fa fa-check"></i></button>
                                    @endif
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                        <!-- Paginación -->
                    <div class="d-flex justify-content-center">
                        {{ $productos->links("pagination::bootstrap-4") }}
                    </div>
                </div>





            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCrearEditar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" wire:ignore.self >
        <div class="modal-dialog modal-dialog modal-dialog-center">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" >Detalle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                @if ($detalle)
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5" id="slider-content"><img src="{{$url.$detalle->imagen}}" height="300" width="100%"></div>
                        <div class="col-md-5 offset-1" id="product-content">
                            <p><strong>Tipo: </strong>{{$detalle->tipoProducto->tipo}}</p>
                            <p><strong>Nombre: </strong>{{$detalle->nombre}}</p>
                            <p><strong>Código: </strong>{{$detalle->codigo}}</p>
                            <p><strong>Marca: </strong>{{$detalle->marca->marca}}</p>
                            <p><strong>Categoría: </strong>{{$detalle->categoria->categoria}}</p>
                            <p><strong>Unidad: </strong>{{$detalle->unidad->unidad}}</p>
                            <p><strong>Estado: </strong>{{$detalle->estado == 1 ? 'Activo' : 'Inactivo'}}</p>
                            <p><strong>Descripción: </strong>{{$detalle->descripcion}}</p>
                        </div>


                        @if ($detalle->sucursal && count($detalle->sucursal) > 0)
                        <div class="col-md-12 mt-2" id="product-warehouse-section">
                            <h5>Cantidad de almacén</h5>
                            <table class="table table-bordered table-hover product-warehouse-list">


                            <thead>
                                <tr>
                                    <th>Almacén</th>
                                    <th>Cantidad</th>
                                </tr>
                            </thead>
                                <tbody>

                                    @foreach ($detalle->sucursal as $sucursal)

                                        <tr>
                                            <td>{{$sucursal->local}}</td>
                                            <td>{{$sucursal->pivot->cantidad}}</td>
                                        </tr>

                                    @endforeach

                                 </tbody>
                            </table>
                        </div>
                        @endif
                    </div>

                    <h5 id="combo-header"></h5>
                    <table class="table table-bordered table-hover item-list">

                    </table>
                </div>
                @endif

                <div class="modal-footer">
                    <button  wire:click="closeModal()" type="button" class="btn btn-secondary" data-dismiss="modal" >Cerrar</button>

                </div>
            </div>
        </div>
    </div>

</div>

<script>

    window.addEventListener('DOMContentLoaded', () => {
        window.livewire.on('openModal', () => {
            new bootstrap.Modal(document.getElementById('modalCrearEditar')).show();
        });

        window.livewire.on('closeModal', () => {
            bootstrap.Modal.getInstance(document.getElementById('modalCrearEditar')).hide();
        });
    });
</script>
