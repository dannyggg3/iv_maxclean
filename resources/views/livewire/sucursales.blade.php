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
                                placeholder="Sucursales" wire:model="ftexto">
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
                <h1>Sucursales</h1>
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
                <button wire:click="create" type="button" class="btn btn-primary">Crear Nueva Sucursal</button>

                <div class="table-responsive">

                    <!-- Tabla de categorías -->
                    <table class="table">
                        <!-- ... cabezal de la tabla ... -->
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Sucursal</th>
                                <th>direccion</th>
                                <th>Telefono</th>
                                <th>Email</th>
                                <th>Establecimeinto</th>
                                <th>Punto de emisión</th>
                                <th>Secuencial</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>



                        <tbody>
                            @foreach ($sucursales as $sucursal)
                                <tr>
                                    <!-- ... datos de la categoría ... -->

                                    <td>{{ $sucursal->id }}</td>
                                    <td>{{ $sucursal->local }}</td>
                                    <td>{{ $sucursal->direccion }} </td>
                                    <td>{{ $sucursal->telefono }} </td>
                                    <td>{{ $sucursal->email }} </td>
                                    <td>{{ $sucursal->establecimiento }} </td>
                                    <td>{{ $sucursal->punto_emision }} </td>
                                    <td>{{ $sucursal->secuencial }} </td>
                                    <td>
                                        @if ($sucursal->estado == 1)
                                            <span class="badge badge-success light border-0">ACTIVO</span>
                                        @else
                                            <span class="badge badge-danger light border-0">INACTIVO</span>
                                        @endif
                                    </td>


                                    <td>

                                        {{-- BOTONES CON ICONOS PARA ACTIALIZAR Y ACTIVAR O DESACTIVAR --}}
                                        <button wire:click="edit({{ $sucursal->id }})" class="btn btn-primary"
                                            title="Editar"><i class="fa fa-pencil"></i></button>

                                        @if ($sucursal->id != 1)
                                            @if ($sucursal->estado == 1)
                                                <button wire:click="estado({{ $sucursal->id }})" class="btn btn-danger"
                                                    title="Desactivar"><i class="fa fa-times"></i></button>
                                            @else
                                                <button wire:click="estado({{ $sucursal->id }})"
                                                    class="btn btn-success" title="Activar"><i
                                                        class="fa fa-check"></i></button>
                                            @endif
                                        @endif


                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Paginación -->
                    <div class="d-flex justify-content-center">
                        {{ $sucursales->links('pagination::bootstrap-4') }}
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalCrearEditar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
        wire:ignore.self>
        <div class="modal-dialog modal-dialog modal-dialog-center">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $sucursalId ? 'Editar' : 'Añadir' }} Proveedor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>

                        {{-- $this->sucursalId = '';
        $this->local = '';
        $this->direccion = '';
        $this->devolucion = '';
        $this->establecimiento = '';
        $this->puntoEmision = '';
        $this->secuencial = '';
        $this->telefono = '';
        $this->email = '';
        $this->estado = 1; --}}
                        <div class="mb-3">
                            <label for="local" class="col-form-label">Sucursal:</label>
                            <input type="text" class="form-control" wire:model="local">
                            @error('local')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="mb-3">
                            <label for="direccion" class="col-form-label">Direccion:</label>
                            <input type="text" class="form-control" wire:model="direccion">
                            @error('direccion')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="col-form-label">Telefono:</label>
                            <input type="text" class="form-control" wire:model="telefono">
                            @error('telefono')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="col-form-label">Email:</label>
                            <input type="text" class="form-control" wire:model="email">
                            @error('email')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- establecieminto --}}
                        <div class="mb-3">
                            <label for="establecimiento" class="col-form-label">Establecimiento:</label>
                            <input type="text" class="form-control" wire:model="establecimiento">
                            @error('establecimiento')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- puntoEmision --}}
                        <div class="mb-3">
                            <label for="puntoEmision" class="col-form-label">Punto de emisión:</label>
                            <input type="text" class="form-control" wire:model="puntoEmision">
                            @error('puntoEmision')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- secuencial --}}
                        <div class="mb-3">
                            <label for="secuencial" class="col-form-label">Secuencial:</label>
                            <input type="text" class="form-control" wire:model="secuencial">
                            @error('secuencial')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- devolucion --}}
                        <div class="mb-3">
                            <label for="devolucion" class="col-form-label">Secuencial Devolución:</label>
                            <input type="text" class="form-control" wire:model="devolucion">
                            @error('devolucion')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- estado --}}

                        <div class="mb-3">
                            <label for="estado" class="col-form-label">Estado:</label>
                            <select class="form-control" wire:model="estado">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button wire:click="closeModal()" type="button" class="btn btn-secondary"
                        data-dismiss="modal">Cerrar</button>
                    <button wire:click="store()" type="button" class="btn btn-primary">Guardar</button>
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
