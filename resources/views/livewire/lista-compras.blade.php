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
                <h1>Compras</h1>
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
                <a wire:click="create" href="/nueva-compra" class="btn btn-primary">Crear Nueva Compra</a>

                <div class="table-responsive">
                    <!-- Tabla de categorías -->
                    <table class="table">
                        <!-- ... cabezal de la tabla ... -->
                        <thead>
                            <tr>
                                <th>Documento</th>
                                <th>Proveedor</th>
                                <th>Identificación</th>
                                <th>Sucursal</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($compras as $compra)
                                <tr>
                                    <!-- ... datos de la categoría ... -->

                                    <td>{{ $compra->documento }} </td>
                                    <td>{{ $compra->proveedor->nombre }}</td>
                                    <td>{{ $compra->proveedor->documento }}</td>
                                    <td>{{ $compra->sucursal->local }}</td>

                                    {{-- separar fecha por el espacio  --}}
                                    @php
                                        $fecha = explode(' ', $compra->fecha);
                                    @endphp
                                    <td>{{ $fecha[0] }}</td>
                                    <td>{{ $compra->total }}</td>
                                    <td>{{ $compra->estadoCV->estado }}</td>
                                    <td>

                                        <a href="/nueva-compra?compraId={{ $compra->id }}" class="btn btn-primary"
                                            title="Editar"><i class="fa fa-eye"></i></a>
                                        @if ($compra->estados_cv_id == 1)
                                            <button wire:click="anular({{ $compra->id }})" class="btn btn-danger"
                                                title="Anular compra"><i class="fa fa-remove"></i></button>
                                        @endif

                                        {{-- BOTONES CON ICONOS PARA ACTIALIZAR Y ACTIVAR O DESACTIVAR --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Paginación -->
                    <div class="d-flex justify-content-center">
                        {{ $compras->links('pagination::bootstrap-4') }}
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
                    <p> <b>Se restará el stock de los productos que contiene la compra si aun estan disponibles</b> </p>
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
