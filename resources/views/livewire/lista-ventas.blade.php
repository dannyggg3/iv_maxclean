<div class="row">

    <div wire:loading.flex class="loading-overlay" wire:target="regenerar">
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

                        <div class="col-xl-3 col-sm-6">
                            <input type="date" class="form-control mb-xl-0 mb-3" id="exampleFormControlInput1"
                                placeholder="Fecha" wire:model="fFecha">
                        </div>


                        <div class="col-xl-3  col-sm-6 mb-3 mb-xl-0">
                            <select class="form-control default-select dashboard-select-2 h-auto wide"
                                aria-label="Default select example" wire:model="fEstado">
                                <option selected>Estado</option>
                                <option value="4">Procesada</option>
                                <option value="5">Anulada</option>
                            </select>
                        </div>


                        {{-- fFecha --}}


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
                <h1>Ventas</h1>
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
                <a href="/nueva-venta" class="btn btn-primary">Crear Nueva Venta</a>

                <div class="table-responsive">
                    <!-- Tabla de categorías -->
                    <table class="table">
                        <!-- ... cabezal de la tabla ... -->
                        <thead>
                            <tr>
                                <th>Factura</th>
                                <th>Cliente</th>
                                <th>Identificación</th>
                                <th>Sucursal</th>
                                <th>Usuario</th>

                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Estado Sri</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($ventas as $venta)
                                <tr>
                                    <!-- ... datos de la categoría ... -->

                                    <td>{{ $venta->factura }} </td>
                                    <td>{{ $venta->cliente->nombre }}</td>
                                    <td>{{ $venta->cliente->documento }}</td>
                                    <td>{{ $venta->sucursal->local }}</td>
                                    <td>{{ $venta->user->name }}</td>

                                    {{-- separar fecha por el espacio  --}}
                                    @php
                                        $fecha = explode(' ', $venta->fecha);
                                    @endphp
                                    <td>{{ $fecha[0] }}</td>
                                    <td>{{ $venta->total }}</td>
                                    <td>{{ $venta->tipoVenta->tipo }}</td>
                                    <td>{{ $venta->estadoCV->estado }}</td>
                                    <td>
                                        @if ($venta->tipo_venta_id == 1)
                                            {{ $venta->estado_factura }}
                                        @else
                                            --
                                        @endif
                                    </td>
                                    <td>




                                        @if ($venta->estados_cv_id == 4)
                                            <a href="/recibo?id={{ $venta->id }}" class="btn btn-primary"
                                                title="Imprimir"><i class="fa fa-print"></i></a>

                                            @if ($venta->tipo_venta_id == 1)
                                                @if ($venta->estado_factura == 'AUTORIZADO')
                                                    <a href="{{ $url . $venta->claveacceso . '.pdf' }}" target="_blank"
                                                        class="btn btn-success" title="Factura"><i
                                                            class="fa fa-print"></i></a>
                                                @else
                                                    <button wire:click="regenerar({{ $venta->id }})" target="_blank"
                                                        class="btn btn-warning" title="Generar"><i
                                                            class="fa fa-refresh"></i></button>
                                                @endif
                                            @endif

                                            <button wire:click="anular({{ $venta->id }})" class="btn btn-danger"
                                                title="Anular Venta"><i class="fa fa-remove"></i></button>
                                        @endif

                                        {{-- BOTONES CON ICONOS PARA ACTIALIZAR Y ACTIVAR O DESACTIVAR --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Paginación -->
                    <div class="d-flex justify-content-center">
                        {{ $ventas->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- modal anular  --}}

    <div class="modal" id="modal-anular" tabindex="-1" role="dialog" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Esta seguro de anular la compra.</p>
                    <p> <b>Se restablecerá el stock de los productos que contiene la venta </b>
                    </p>
                </div>
                <div class="modal-footer">
                    <!-- Mensajes de sesión -->
                    @if (session()->has('messageError'))
                        <div class="alert alert-danger">
                            {{ session('messageError') }}
                        </div>
                    @endif
                    <button wire:click="confirmaAnula()" type="button" class="btn btn-danger">Anular</button>
                    <button wire:click="closeModal()" type="button" class="btn btn-secondary"
                        data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        window.livewire.on('openModal', () => {
            new bootstrap.Modal(document.getElementById('modal-anular')).show();
        });

        window.livewire.on('closeModal', () => {
            bootstrap.Modal.getInstance(document.getElementById('modal-anular')).hide();
        });
    });
</script>
