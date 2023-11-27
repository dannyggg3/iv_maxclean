<section class="forms">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <h4>Añadir compra</h4>
                    </div>
                    <div class="card-body">
                        <p class="italic"><small>Las etiquetas de campo marcadas con * son campos de entrada
                                obligatorios.</small></p>

                        <div class="row" wire:ignore.self>
                            <div class="col-md-12">
                                <div class="row">
                                    @if (session()->has('message'))
                                        <div class="alert alert-success">
                                            {{ session('message') }}
                                        </div>
                                    @endif



                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Documento</label>
                                            <input wire:model="documento" type="text" name="documento"
                                                class="form-control date" readonly placeholder="">
                                            @error('documento')
                                                <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Fecha</label>
                                            @if ($compraId == null)
                                                <input wire:model="fecha" type="date" name="fecha"
                                                    class="form-control date" placeholder="Choose date">
                                            @else
                                                <input wire:model="fecha" type="date" name="fecha"
                                                    class="form-control date" placeholder="Choose date" readonly>
                                            @endif

                                            @error('fecha')
                                                <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Almacén *</label>
                                            <select wire:model="sucursales_id" class="form-control "
                                                name="sucursales_id">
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

                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Proveedor *</label>
                                            <select wire:model="proveedores_id" class="form-control "
                                                name="proveedores_id">
                                                <option value="">Selecciona un proveedor</option>
                                                @foreach ($proveedores as $proveedor)
                                                    <option value="{{ $proveedor->id }}">{{ $proveedor->documento }} -
                                                        {{ $proveedor->nombre }}</option>
                                                @endforeach
                                            </select>
                                            @error('proveedores_id')
                                                <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <div class="form-group"></div>
                                        <label>Recibida *</label>
                                        <select wire:model="recibida" class="form-control " name="recibida">
                                            <option value="">Selecciona una opción</option>
                                            <option value="1">Si</option>
                                            <option value="0">No</option>
                                        </select>
                                        @error('recibida')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Pagada *</label>
                                            <select wire:model="pagada" class="form-control " name="pagada">
                                                <option value="">Selecciona una opción</option>
                                                <option value="1">Si</option>
                                                <option value="0">No</option>
                                            </select>
                                            @error('pagada')
                                                <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Estado *</label>
                                            <select  wire:model="estados_cv_id"  class="form-control " name="estados_cv_id"   >
                                                <option value="">Seleccionaun estado</option>
                                                @foreach ($estadosCV as $estadoCv)
                                                    <option value="{{$estadoCv->id}}">{{$estadoCv->estado}}</option>
                                                @endforeach
                                            </select>
                                            @error('estados_cv_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div> --}}

                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Documento adjunto</label> <i class="dripicons-question"
                                                data-toggle="tooltip" title=""
                                                data-original-title="Only jpg, jpeg, png, gif, pdf, csv, docx, xlsx and txt file is supported"></i>
                                            @if ($compraId == null)
                                                <input wire:model="documento_cargado" type="file" name="document"
                                                    class="form-control">
                                            @else
                                                <a href="{{ asset('storage/' . $documento_adjunto) }}"
                                                    target="_blank">Ver documento</a>
                                            @endif

                                            @error('documento_cargado')
                                                <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Documento Referencia</label>
                                            @if ($compraId == null)
                                                <input wire:model="referencia" type="text" name="document"
                                                    class="form-control">
                                            @else
                                                <input readonly wire:model="referencia" type="text" name="document"
                                                    class="form-control">
                                            @endif
                                            @error('referencia')
                                                <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>



                                <div class="col-md-12 mt-3">
                                    <label>Seleccionar producto</label>
                                    <div class="search-box input-group">
                                        <button class="btn btn-secondary"><i class="fa fa-barcode"></i></button>

                                        @if ($compraId == null)
                                            <input type="text" list="list-timezone" id="input-datalist"
                                                wire:model="search" name="product_code_name"
                                                id="lims_productcodeSearch"
                                                placeholder="Por favor escriba el código del producto y seleccione..."
                                                class="form-control ui-autocomplete-input" autocomplete="off">
                                        @endif

                                        <datalist id="list-timezone">
                                            @foreach ($results as $producto)
                                                <option data-value="{{ $producto->codigo }}"
                                                    value="{{ $producto->codigo }} - {{ $producto->nombre }}">
                                                </option>
                                            @endforeach
                                        </datalist>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h5>Tabla de orden *</h5>
                                    <div class="table-responsive mt-3">
                                        <table id="myTable" class="table table-hover order-list">
                                            <thead>
                                                <tr>
                                                    <th>Nombre</th>
                                                    <th>Codigo</th>
                                                    <th>Cantidad</th>
                                                    <th class="recieved-product-qty d-none">Recibido</th>
                                                    {{-- <th>Lote N º</th>
                                                        <th>Fecha V.</th> --}}
                                                    <th>Costo unitario</th>
                                                    <th>Descuento</th>
                                                    <th>Iva</th>
                                                    <th>Total</th>
                                                    <th><i class="dripicons-trash"></i></th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @foreach ($detalleCompra as $detalleCompra)
                                                    <tr>
                                                        <td> <a
                                                                wire:click="editarDetalle('{{ $detalleCompra['codigo'] }}')">{{ $detalleCompra['nombre'] }}</a>
                                                        </td>
                                                        <td>{{ $detalleCompra['codigo'] }}</td>
                                                        <td>
                                                            @if ($compraId == null)
                                                                <input type="number" min="1"
                                                                    wire:change="editCantidad($event.target.value,'{{ $detalleCompra['codigo'] }}')"
                                                                    class="form-control qty" name="qty[]"
                                                                    value="{{ $detalleCompra['cantidad'] }}"
                                                                    step="any">
                                                            @else
                                                                {{ $detalleCompra['cantidad'] }}
                                                            @endif


                                                        </td>
                                                        <td class="recieved-product-qty d-none"><input type="number"
                                                                class="form-control recieved" name="recieved[]"
                                                                value="{{ $detalleCompra['cantidad'] }}"
                                                                step="any"></td>
                                                        {{-- <td><input type="number" wire:change="edit($event.target.value)" class="form-control batch-no" name="batch_no[]"  value="{{$detalleCompra['lote']}}"></td>
                                                        <td><input type="number" wire:change="edit($event.target.value)" class="form-control expired-date" name="expired_date[]"  value="{{$detalleCompra['fecha']}}"></td> --}}
                                                        <td class="net_unit_cost">{{ $detalleCompra['costo'] }}</td>
                                                        <td class="discount">{{ $detalleCompra['descuento'] }}</td>
                                                        <td class="tax">{{ $detalleCompra['iva'] }}</td>
                                                        <td class="sub-total">
                                                            {{ number_format($detalleCompra['total'], 2, '.', '') }}
                                                        </td>
                                                        <td>
                                                            @if ($compraId == null)
                                                                <button type="button"
                                                                    wire:click="deleteDetalle('{{ $detalleCompra['codigo'] }}')"
                                                                    class="ibtnDel btn btn-md btn-danger">Borrar</button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach

                                                {{-- <tr><td>CATAFLAN DD * 12 GRAGEAS<button type="button" class="edit-product btn btn-link" data-toggle="modal" data-target="#editModal"> <i class="dripicons-document-edit"></i></button></td><td>7861006112479</td><td><input type="number" class="form-control qty" name="qty[]" value="1" step="any" ></td><td class="recieved-product-qty d-none"><input type="number" class="form-control recieved" name="recieved[]" value="1" step="any"></td><td><input type="text" class="form-control batch-no" name="batch_no[]" ></td><td><input type="text" class="form-control expired-date" name="expired_date[]" ></td><td class="net_unit_cost">6.19</td><td class="discount">0.00</td><td class="tax">0.00</td><td class="sub-total">6.19</td><td><button type="button" class="ibtnDel btn btn-md btn-danger">Borrar</button></td><input type="hidden" class="product-code" name="product_code[]" value="7861006112479"><input type="hidden" class="product-id" name="product_id[]" value="826"><input type="hidden" class="purchase-unit" name="purchase_unit[]" value="CAJA * 12"><input type="hidden" class="net_unit_cost" name="net_unit_cost[]" value="6.19"><input type="hidden" class="discount-value" name="discount[]" value="0.00"><input type="hidden" class="tax-rate" name="tax_rate[]" value="0.00"><input type="hidden" class="tax-value" name="tax[]" value="0.00"><input type="hidden" class="subtotal-value" name="subtotal[]" value="6.19"><input type="hidden" class="imei-number" name="imei_number[]" value=""></tr> --}}
                                            </tbody>



                                            <tfoot class="tfoot active">
                                                <tr>
                                                    <th colspan="2">Total</th>
                                                    <th id="total-qty">{{ number_format($totalCantidad, 2, '.', '') }}
                                                    </th>
                                                    <th class="recieved-product-qty d-none"></th>
                                                    {{-- <th></th>
                                                    <th></th> --}}
                                                    <th></th>
                                                    <th id="total-discount">
                                                        {{ number_format($totalDescuento, 2, '.', '') }}</th>
                                                    <th id="total-tax">{{ number_format($totalIva, 2, '.', '') }}</th>
                                                    <th id="total">{{ number_format($totalCompra, 2, '.', '') }}
                                                    </th>
                                                    <th><i class="dripicons-trash"></i></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>


                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Nota</label>
                                        <lt-mirror contenteditable="false" style="display: none;"
                                            data-lt-linked="1"><lt-highlighter contenteditable="false"
                                                style="display: none;"><lt-div spellcheck="false"
                                                    class="lt-highlighter__wrapper"
                                                    style="width: 1121.79px !important; height: 131.823px !important; transform: none !important; transform-origin: 562.014px 67.0399px !important; zoom: 1 !important; margin-top: 31.7882px !important; margin-left: 1.11111px !important;"><lt-div
                                                        class="lt-highlighter__scroll-element"
                                                        style="top: 0px !important; left: 0px !important; width: 1121.79px !important; height: 131.823px !important;"></lt-div></lt-div></lt-highlighter><lt-div
                                                spellcheck="false" class="lt-mirror__wrapper notranslate"
                                                data-lt-scroll-top="0" data-lt-scroll-left="0"
                                                data-lt-scroll-top-scaled="0" data-lt-scroll-left-scaled="0"
                                                data-lt-scroll-top-scaled-and-zoomed="0"
                                                data-lt-scroll-left-scaled-and-zoomed="0"
                                                style="border: 1.11111px solid rgb(228, 230, 252) !important; border-radius: 4px !important; direction: ltr !important; font: 400 16px / 1.5 -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot; !important; font-synthesis: weight style small-caps !important; hyphens: manual !important; letter-spacing: normal !important; line-break: auto !important; margin: 30.6771px 0px 0px !important; padding: 6px 12px !important; text-align: start !important; text-decoration: none solid rgb(73, 80, 87) !important; text-indent: 0px !important; text-rendering: auto !important; text-transform: none !important; transform: none !important; transform-origin: 562.014px 67.0399px !important; unicode-bidi: normal !important; white-space: pre-wrap !important; word-spacing: 0px !important; overflow-wrap: break-word !important; writing-mode: horizontal-tb !important; zoom: 1 !important; -webkit-locale: auto !important; -webkit-rtl-ordering: logical !important; width: 1097.81px !important; height: 119.858px !important;"><lt-div
                                                    class="lt-mirror__canvas"
                                                    style="margin-top: 0px !important; margin-left: 0px !important; width: 1097.81px !important; height: 120px !important;"></lt-div></lt-div></lt-mirror>
                                        <textarea wire:model="nota" rows="5" class="form-control" name="note" data-lt-tmp-id="lt-854675"
                                            spellcheck="false" data-gramm="false"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                @if ($compraId == null)
                                    <button type="button" wire:click="guardar" class="btn btn-primary mt-4"
                                        id="submit-btn">Enviar</button>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>


    <div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"
        class="modal modal-lg fade text-left" wire:ignore.self>
        <div role="document" class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="modal-header" class="modal-title"> {{ $nombreAgrega }} </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        @if (session()->has('messageError'))
                            <div class="alert alert-danger">
                                {{ session('messageError') }}
                            </div>
                        @endif
                        <div class="row modal-element">
                            <div class="col-md-4 mt-3 form-group">
                                <label>Cantidad</label>
                                <input type="number" name="edit_qty" class="form-control"
                                    step="any"wire:model="cantidadAgrega">
                            </div>

                            <div class="col-md-4 mt-3 form-group">
                                <label>Descuento por unidad</label>
                                <input type="number" step="0.01" name="edit_discount" class="form-control"
                                    step="any"wire:model="decuentoAgrega">
                            </div>

                            <div class="col-md-4 mt-3 form-group">
                                <label>Costo unitario</label>
                                <input type="number" step="0.01" name="edit_unit_cost" class="form-control"
                                    step="any"wire:model="costoAgrega">
                            </div>

                            <div class="col-md-4 mt-3 form-group">
                                <label>Tiene iva</label>
                                <select name="edit_tax" class="form-control" wire:model="tieneIvaAgrega">
                                    <option value="0">No</option>
                                    <option value="1">Si</option>
                                </select>
                            </div>


                        </div>


                        @if ($compraId == null)
                            <button type="button" wire:click="agregarDetalle" name="update_btn"
                                class="btn btn-primary mt-4">Agregar</button>
                        @endif

                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        window.livewire.on('openModal', () => {

            //si ya esta abierto el modal no lo vuelva abrir
            if (document.getElementById('editModal').classList.contains('show')) {
                return;
            }

            new bootstrap.Modal(document.getElementById('editModal')).show();
        });

        window.livewire.on('closeModal', () => {
            //cerrar todos los modal con la clae modal-backdrop fade show
            var modals = document.getElementsByClassName('modal-backdrop');
            for (var i = 0; i < modals.length; i++) {
                modals[i].classList.remove('modal-backdrop', 'fade', 'show');
            }
            bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
        });
    });
</script>
