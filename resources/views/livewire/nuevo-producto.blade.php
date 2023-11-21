
<div class="row">


    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h1> {{$productoId!=''?'Actualizar' : 'Nuevo' }} Producto {{$productoId!=''?$nombre:''}}</h1>
                <!-- El resto del contenido de tu página aquí -->

                <!-- Mensajes de sesión -->
                @if(session()->has('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif
            </div>

            <div class="card-body">

                <form>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nombre" class="col-form-label">Nombre:</label>
                                <input type="text" class="form-control"  wire:model="nombre">
                                @error('nombre') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>



                        <div class="col-md-6">

                            <label for="codigo" class="col-form-label">Código:</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" wire:model="codigo" placeholder="Codigo SKU">
                                <button wire:click="generarCodigo" class="btn btn-primary" type="button">GEN</button>
                            </div>
                            @error('codigo') <span class="text-danger error">{{ $message }}</span>@enderror


                        </div>


                    </div>



                    {{-- costo y precio --}}

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="costo" class="col-form-label">Costo:</label>
                                <input type="number"  step="0.01" class="form-control"  wire:model="costo">
                                @error('costo') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="precio" class="col-form-label">Precio:</label>
                                <input type="number" step="0.01"  class="form-control"  wire:model="precio">
                                @error('precio') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="ubicacion" class="col-form-label">Ubicación:</label>
                                <input type="text" step="0.01"  class="form-control"  wire:model="ubicacion">
                                @error('ubicacion') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>



                    </div>

                    {{-- detalle y lote_fecha --}}
                    <div class="row">

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="detalle" class="col-form-label">Detalle:</label>
                                <input type="text" class="form-control"  wire:model="detalle">
                                @error('detalle') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        {{-- <div class="col-md-6">

                            <div class="mb-3">
                                <label for="lote_fecha" class="col-form-label">Lote y Fecha de expiración:</label>
                                <select class="form-control" wire:model="lote_fecha">
                                    <option value="">Seleccione</option>
                                    <option value="1">Si</option>
                                    <option value="0">No</option>
                                </select>
                                @error('lote_fecha') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>

                        </div> --}}
                    </div>

                       {{-- iva_incluido y cantidad_alerta --}}
                       <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="iva_incluido" class="col-form-label">IVA Incluido:</label>
                                <select class="form-control" wire:model="iva_incluido">
                                    <option value="">Seleccione</option>
                                    <option value="1">Si</option>
                                    <option value="0">No</option>
                                </select>
                                @error('iva_incluido') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        {{-- tiene_iva --}}

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="tiene_iva" class="col-form-label">Producto con IVA:</label>
                                <select class="form-control" wire:model="tiene_iva">
                                    <option value="">Seleccione</option>
                                    <option value="1">Si</option>
                                    <option value="0">No</option>
                                </select>
                                @error('tiene_iva') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="cantidad_alerta" class="col-form-label">Cantidad Alerta:</label>
                                <input type="number" class="form-control"  wire:model="cantidad_alerta">
                                @error('cantidad_alerta') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    {{--  categorias_id y marca_id --}}

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="categorias_id" class="col-form-label">Categoría:</label>
                                <select class="form-control" wire:model="categorias_id">
                                    <option value="">Seleccione</option>
                                    @foreach ($categorias as $categoria)
                                        <option value="{{$categoria->id}}">{{$categoria->categoria}}</option>
                                    @endforeach
                                </select>
                                @error('categorias_id') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="marcas_id" class="col-form-label">Marca:</label>
                                <select class="form-control" wire:model="marcas_id">
                                    <option value="">Seleccione</option>
                                    @foreach ($marcas as $marca)
                                        <option value="{{$marca->id}}">{{$marca->marca}}</option>
                                    @endforeach
                                </select>
                                @error('marcas_id') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- tipo_producto_id y unidades_id --}}

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tipo_producto_id" class="col-form-label">Tipo Producto:</label>
                                <select class="form-control" wire:model="tipo_producto_id">
                                    <option value="">Seleccione</option>
                                    @foreach ($tipoProductos as $tipo_producto)
                                        <option value="{{$tipo_producto->id}}">{{$tipo_producto->tipo}}</option>
                                    @endforeach
                                </select>
                                @error('tipo_producto_id') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unidades_id" class="col-form-label">Unidad:</label>
                                <select class="form-control" wire:model="unidades_id">
                                    <option value="">Seleccione</option>
                                    @foreach ($unidades as $unidad)
                                        <option value="{{$unidad->id}}">{{$unidad->unidad}}</option>
                                    @endforeach
                                </select>
                                @error('unidades_id') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- imagenCarga y estado --}}

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="imagenCarga" class="col-form-label">Imagen:</label>
                                <input type="file" class="form-control"  wire:model="imagenCarga">
                                @error('imagenCarga') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="estado" class="col-form-label">Estado:</label>
                                <select class="form-control" wire:model="estado">
                                    <option value="">Seleccione</option>
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                                @error('estado') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <button wire:click="store" class="btn btn-primary" type="button">Guardar</button>
                            </div>
                        </div>
                    </div>


                </form>

            </div>
        </div>
    </div>

</div>









