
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
                                <input type="text" class="form-control mb-xl-0 mb-3" id="exampleFormControlInput1" placeholder="Categoría" wire:model="fCategoria">
                            </div>
                            <div class="col-xl-3  col-sm-6 mb-3 mb-xl-0">
                                <select class="form-control default-select dashboard-select-2 h-auto wide" aria-label="Default select example" wire:model="fEstado">
                                    <option selected>Estado</option>
                                    <option value="1">Activo</option>
                                    <option value="2">Inactivo</option>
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
                    <h1>Categorias</h1>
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
                    <button wire:click="create" type="button" class="btn btn-primary">Crear Nueva Categoría</button>

                    <div class="table-responsive">
                        <!-- Tabla de categorías -->
                        <table class="table"  >
                            <!-- ... cabezal de la tabla ... -->
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Imagen</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody >
                                @foreach($categorias as $categoria)
                                <tr>
                                    <!-- ... datos de la categoría ... -->

                                    <td>{{$categoria->id}}</td>
                                    <td>{{$categoria->categoria}}</td>
                                    <td> <img src="{{$url.$categoria->imagen}}" alt="" class="avatar avatar-md"> </td>
                                    <td>

                                        @if ($categoria->estado == 1)
                                            <span class="badge badge-success light border-0">ACTIVO</span>
                                        @else
                                            <span class="badge badge-danger light border-0">INACTIVO</span>

                                        @endif


                                    </td>
                                    <td>

                                        {{-- BOTONES CON ICONOS PARA ACTIALIZAR Y ACTIVAR O DESACTIVAR --}}
                                        <button wire:click="edit({{ $categoria->id }})" class="btn btn-primary" title="Editar"><i class="fa fa-pencil"></i></button>

                                        @if ($categoria->estado == 1)
                                            <button wire:click="estado({{ $categoria->id }})" class="btn btn-danger" title="Desactivar"><i class="fa fa-times"></i></button>
                                        @else
                                            <button wire:click="estado({{ $categoria->id }})" class="btn btn-success" title="Activar"><i class="fa fa-check"></i></button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                            <!-- Paginación -->
                        <div class="d-flex justify-content-center">
                            {{ $categorias->links("pagination::bootstrap-4") }}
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
                        <h5 class="modal-title" >{{ $categoriaId ? 'Editar' : 'Añadir' }} Categoría</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form>

                            <div class="mb-3">
                                <label for="categoriaNombre" class="col-form-label">Categoría:</label>
                                <input type="text" class="form-control"  wire:model="categoriaNombre">
                                @error('categoriaNombre') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>

                            {{-- INPUT TYPE FILE PARA GUARDAR IMAGEN --}}
                            <div class="mb-3">
                                <label for="imagenCarga" class="col-form-label">Imagen:</label>
                                <input type="file" class="form-control"  wire:model="imagenCarga">
                                @error('imagenCarga') <span class="text-danger error">{{ $message }}</span>@enderror

                            </div>

                            {{-- SI EXISTE LA IMAGEN MOSTRAR --}}
                            @if ($categoriaImagen)
                                <img src="{{ $url.$categoriaImagen }}" class="img-fluid mb-3" width="200px">
                            @endif

                            <div class="mb-3">
                                <label for="categoriaEstado" class="col-form-label">Estado:</label>
                                <select class="form-control"  wire:model="categoriaEstado">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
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








