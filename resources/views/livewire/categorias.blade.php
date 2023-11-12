
    <div class="row">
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
                    <!-- Botón para crear nueva categoría --><button wire:click="create" type="button" class="btn btn-primary">Crear Nueva Categoría</button>
                     {{-- <button wire:click="create()" type="button" class="btn btn-primary">Crear Nueva Categoría</button> --}}

                    <!-- Tabla de categorías -->
                    <table class="table" id="myTable" >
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

        {{-- MODAL ALERTA PARA DESACTIVAR A ACTIVAR  --}}
    </div>



        <script type="text/javascript" data-turbo-eval="true" data-turbolinks-eval="true">
            document.addEventListener('livewire:load', function () {
                $('#myTable').DataTable();
            });

            window.addEventListener('refreshComponent', event => {
                $(event.detail.componentName).DataTable()
                console.log('Updated table : ' + event.detail.componentName)
            })
        </script>

      <script>

        window.addEventListener('DOMContentLoaded', () => {
            window.livewire.on('openModal', () => {
                new bootstrap.Modal(document.getElementById('modalCrearEditar')).show();
            });

            window.livewire.on('closeModal', () => {
                bootstrap.Modal.getInstance(document.getElementById('modalCrearEditar')).hide();
            });

            // window.livewire.on('table', () => {

            //     var table = $('#example').DataTable({
            //     createdRow: function ( row, data, index ) {
            //     $(row).addClass('selected')
            //     } ,
            //     language: {
            //         paginate: {
            //         next: '<i class="fa-solid fa-angle-right"></i>',
            //         previous: '<i class="fa-solid fa-angle-left"></i>'
            //         }
            //     }
            // });
            // });

        });
    </script>








