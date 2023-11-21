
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
                            <input type="text" class="form-control mb-xl-0 mb-3" id="exampleFormControlInput1" placeholder="Categoría" wire:model="ftexto">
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
                <h1>Proveedores</h1>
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
                <button wire:click="create" type="button" class="btn btn-primary">Crear Nuevo Proveedor</button>

                <div class="table-responsive">

                      <!-- Tabla de categorías -->
                <table class="table"  >
                    <!-- ... cabezal de la tabla ... -->
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Docuemnto</th>
                            <th>Nombre</th>
                            <th>Direccion</th>
                            <th>Email</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody >
                        @foreach($proveedores as $proveedor)
                        <tr>
                            <!-- ... datos de la categoría ... -->

                            <td>{{$proveedor->id}}</td>
                            <td>{{$proveedor->documento}}</td>
                            <td>{{$proveedor->nombre}} </td>
                            <td>{{$proveedor->direccion}} </td>
                            <td>{{$proveedor->correo}} </td>
                            <td>
                                @if ($proveedor->estado == 1)
                                    <span class="badge badge-success light border-0">ACTIVO</span>
                                @else
                                    <span class="badge badge-danger light border-0">INACTIVO</span>

                                @endif
                            </td>
                            <td>

                                {{-- BOTONES CON ICONOS PARA ACTIALIZAR Y ACTIVAR O DESACTIVAR --}}
                                <button wire:click="edit({{ $proveedor->id }})" class="btn btn-primary" title="Editar"><i class="fa fa-pencil"></i></button>

                                @if ($proveedor->estado == 1)
                                    <button wire:click="estado({{ $proveedor->id }})" class="btn btn-danger" title="Desactivar"><i class="fa fa-times"></i></button>
                                @else
                                    <button wire:click="estado({{ $proveedor->id }})" class="btn btn-success" title="Activar"><i class="fa fa-check"></i></button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                          <!-- Paginación -->
                        <div class="d-flex justify-content-center">
                            {{ $proveedores->links("pagination::bootstrap-4") }}
                        </div>

                </div>


            </div>
        </div>
    </div>

          <!-- Modal -->
    <div class="modal fade" id="modalCrearEditar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" wire:ignore.self >
        <div class="modal-dialog modal-dialog modal-dialog-center">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" >{{ $proveedorId ? 'Editar' : 'Añadir' }} Proveedor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>

                        <div class="mb-3">
                            <label for="proveedorTipoIdentificacionId" class="col-form-label">Tipo de identificación:</label>
                            <select class="form-control"  wire:model="proveedorTipoIdentificacionId">
                                    <option value="">Seleccione</option>
                                @foreach($tipoIdentificacion as $tipo)
                                    <option value="{{(string)$tipo->id}}">{{$tipo->tipo}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="proveedorDocumento" class="col-form-label">Identificacón:</label>
                            <input type="text" class="form-control"  wire:model="proveedorDocumento">
                            @error('proveedorDocumento') <span class="text-danger error">{{ $message }}</span>@enderror

                        </div>

                        <div class="mb-3">
                            <label for="proveedorNombre" class="col-form-label">Nombre:</label>
                            <input type="text" class="form-control"  wire:model="proveedorNombre">
                            @error('proveedorNombre') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="proveedorDireccion" class="col-form-label">Dirección:</label>
                            <input type="text" class="form-control"  wire:model="proveedorDireccion">
                            @error('proveedorDireccion') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>



                        <div class="mb-3">
                            <label for="proveedorEmpresa" class="col-form-label">Empresa:</label>
                            <input type="text" class="form-control"  wire:model="proveedorEmpresa">
                            @error('proveedorEmpresa') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="proveedorTelefono" class="col-form-label">Teléfono:</label>
                            <input type="text" class="form-control"  wire:model="proveedorTelefono">
                            @error('proveedorTelefono') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="proveedorCorreo" class="col-form-label">Email:</label>
                            <input type="email" class="form-control"  wire:model="proveedorCorreo">
                            @error('proveedorCorreo') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>



                        <div class="mb-3">
                            <label for="proveedorEstado" class="col-form-label">Estado:</label>
                            <select class="form-control"  wire:model="proveedorEstado">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    @if(session()->has('messageDoc'))
                        <div class="alert alert-danger">
                            {{ session('messageDoc') }}
                        </div>
                    @endif
                    <button  wire:click="closeModal()" type="button" class="btn btn-secondary" data-dismiss="modal" >Cerrar</button>
                    <button  wire:click="store()" type="button" class="btn btn-primary" >Guardar</button>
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








