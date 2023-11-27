<div class="row">

    <div wire:loading.flex class="loading-overlay" wire:target="guardar">
        <div class="spinner"></div>
    </div>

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
                            <input type="text" class="form-control mb-xl-0 mb-3" id="exampleFormControlInput1"
                                placeholder="Búsqueda" wire:model="fBusqueda">
                        </div>
                        <div class="col-xl-3  col-sm-6 mb-3 mb-xl-0">
                            <select class="form-control default-select dashboard-select-2 h-auto wide"
                                aria-label="Default select example" wire:model="fEstado">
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
                            <button wire:click="rFiltros" class="btn btn-danger light"
                                title="Click here to remove filter" type="button">Remover filtros</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h1>Devoluciones de Venta</h1>
                <!-- El resto del contenido de tu página aquí -->

                <!-- Mensajes de sesión -->
                @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif
            </div>

            <div class="card-body">
                <!-- Botón para crear nueva categoría -->
                <a wire:click="create" href="/nueva-devolucion" class="btn btn-primary">Crear Nueva Devolución de
                    Venta</a>

                <div class="table-responsive">
                    <!-- Tabla de categorías -->
                    <table class="table">
                        <!-- ... cabezal de la tabla ... -->
                        <thead>
                            <tr>
                                <th>Documento</th>
                                <th>Factura</th>
                                <th>Cliente</th>
                                <th>Identificación</th>
                                <th>Sucursal</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Usuario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($devoluciones as $devolucionCompra)
                                <tr>
                                    <!-- ... datos de la categoría ... -->

                                    <td>{{ $devolucionCompra->devolucion }} </td>
                                    <td>{{ $devolucionCompra->venta->factura }} </td>
                                    <td>{{ $devolucionCompra->cliente->nombre }}</td>
                                    <td>{{ $devolucionCompra->cliente->documento }}</td>
                                    <td>{{ $devolucionCompra->sucursal->local }}</td>

                                    {{-- separar fecha por el espacio  --}}
                                    @php
                                        $fecha = explode(' ', $devolucionCompra->fecha);
                                    @endphp
                                    <td>{{ $fecha[0] }}</td>
                                    <td>{{ $devolucionCompra->total }}</td>
                                    <td>{{ $devolucionCompra->usuario->name }}</td>

                                    <td>
                                        <a href="/nueva-devolucion?devolucionId={{ $devolucionCompra->id }}"
                                            class="btn btn-primary" title="Editar"><i class="fa fa-eye"></i>
                                        </a>
                                        {{-- BOTONES CON ICONOS PARA ACTIALIZAR Y ACTIVAR O DESACTIVAR --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Paginación -->
                    <div class="d-flex justify-content-center">
                        {{ $devoluciones->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- modal anular  --}}


</div>
