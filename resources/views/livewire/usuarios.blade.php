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
                                placeholder="Búsqueda" wire:model="ftexto">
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
                <h1>Usuarios</h1>
                <!-- El resto del contenido de tu página aquí -->

                <!-- Mensajes de sesión -->
                @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                @if (session()->has('messageError'))
                    <div class="alert alert-danger">
                        {{ session('messageError') }}
                    </div>
                @endif
            </div>

            <div class="card-body">
                <!-- Botón para crear nueva categoría -->
                <button wire:click="create" type="button" class="btn btn-primary">Crear Nuevo Usuario</button>

                <div class="table-responsive">
                    <!-- Tabla de categorías -->
                    <table class="table">
                        <!-- ... cabezal de la tabla ... -->
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Sucursal</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($usuarios as $usuario)
                                <tr>
                                    <!-- ... datos de la categoría ... -->

                                    <td>{{ $usuario->name }}</td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>{{ $usuario->sucursal }} </td>
                                    <td>{{ $usuario->rol }} </td>


                                    <td>
                                        @if ($usuario->estado == 1)
                                            <span class="badge badge-success light border-0">ACTIVO</span>
                                        @else
                                            <span class="badge badge-danger light border-0">INACTIVO</span>
                                        @endif
                                    </td>

                                    @if ($usuario->id != 1)
                                        <td>

                                            {{-- BOTONES CON ICONOS PARA ACTIALIZAR Y ACTIVAR O DESACTIVAR --}}
                                            <button wire:click="edit({{ $usuario->id }})" class="btn btn-primary"
                                                title="Editar"><i class="fa fa-pencil"></i></button>

                                            @if ($usuario->estado == 1)
                                                <button wire:click="estado({{ $usuario->id }})" class="btn btn-danger"
                                                    title="Desactivar"><i class="fa fa-times"></i></button>
                                            @else
                                                <button wire:click="estado({{ $usuario->id }})" class="btn btn-success"
                                                    title="Activar"><i class="fa fa-check"></i></button>
                                            @endif
                                        </td>
                                    @endif



                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Paginación -->
                    <div class="d-flex justify-content-center">
                        {{ $usuarios->links('pagination::bootstrap-4') }}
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
                    <h5 class="modal-title">{{ $usuarioId ? 'Editar' : 'Añadir' }} Proveedor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>

                        <div class="mb-3">
                            <label for="name" class="col-form-label">Nombre:</label>
                            <input type="text" class="form-control" wire:model="name">
                            @error('name')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="mb-3">
                            <label for="email" class="col-form-label">Email:</label>
                            <input type="email" class="form-control" wire:model="email">
                            @error('email')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="clave" class="col-form-label">Clave:</label>
                            <input type="password" class="form-control" wire:model="clave">
                            @error('clave')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12 mt-3">
                            <div class="form-group">
                                <label>Sucursales *</label>

                                <select wire:model="sucursales_id" class="form-control " name="sucursales_id">
                                    <option value="">Selecciona un almacén</option>
                                    @foreach ($sucursales as $sucursal)
                                        <option value="{{ $sucursal->id }}">{{ $sucursal->local }}</option>
                                    @endforeach
                                </select>
                                @error('sucursales_id')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>



                        {{-- rol --}}

                        <div class="col-md-12 mt-3">
                            <div class="form-group">
                                <label>Rol *</label>

                                <select wire:model="rol_id" class="form-control " name="rol_id">
                                    <option value="">Selecciona un rol</option>
                                    @foreach ($roles as $rol)
                                        <option value="{{ $rol->id }}">{{ $rol->rol }}</option>
                                    @endforeach
                                </select>
                                @error('rol_id')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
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
