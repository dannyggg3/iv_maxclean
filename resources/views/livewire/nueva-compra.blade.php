<section class="forms">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <h4>Añadir compra</h4>
                    </div>
                    <div class="card-body">
                        <p class="italic"><small>Las etiquetas de campo marcadas con * son campos de entrada obligatorios.</small></p>
                        <form method="POST" action="https://ecopharmacy.facdata.net/purchases" accept-charset="UTF-8" id="purchase-form" enctype="multipart/form-data"><input name="_token" type="hidden" value="aKDzASqDDJi8Iof1QdjRexQ2KUaOcD3106ex7SjZ">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">


                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Documento</label>
                                            <input type="text" name="documento" class="form-control date" readonly placeholder="">
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Fecha</label>
                                            <input type="date" name="fecha" class="form-control date" placeholder="Choose date">
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">

                                            <label>Almacén *</label>
                                            <select  class="form-control single-select" name="warehouse_id" required="" data-live-search="true">
                                                <option value="">Seleccionar almacén</option>
                                                <option value="1">Almacén principal</option>
                                                <option value="2">Almacén de prueba</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">

                                            <label>Proveedor *</label>
                                            <select  class="form-control single-select" name="warehouse_id" required="" data-live-search="true">
                                                <option value="">Seleccionar almacén</option>
                                                <option value="1">Almacén principal</option>
                                                <option value="2">Almacén de prueba</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Recibida *</label>
                                            <select  class="form-control single-select" name="warehouse_id" required="" data-live-search="true">
                                                <option value="">Seleccionar almacén</option>
                                                <option value="1">Si</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <div class="form-group">
                                            <label>Pagada *</label>
                                            <select  class="form-control single-select" name="warehouse_id" required="" data-live-search="true">
                                                <option value="">Seleccionar almacén</option>
                                                <option value="1">Si</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-4">
                                        <div class="form-group">
                                            <label>Estado *</label>
                                            <select  class="form-control single-select" name="warehouse_id" required="" data-live-search="true">
                                                <option value="">Seleccionar almacén</option>
                                                <option value="1">Si</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                    </div>







                                    <div class="col-md-4 mt-4">
                                        <div class="form-group">
                                            <label>Documento adjunto</label> <i class="dripicons-question" data-toggle="tooltip" title="" data-original-title="Only jpg, jpeg, png, gif, pdf, csv, docx, xlsx and txt file is supported"></i>
                                            <input type="file" name="document" class="form-control">
                                                                                    </div>
                                    </div>



                                    <div class="col-md-12 mt-3">
                                        <label>Seleccionar producto</label>
                                        <div class="search-box input-group">
                                            <button class="btn btn-secondary"><i class="fa fa-barcode"></i></button>
                                            <input type="text" name="product_code_name" id="lims_productcodeSearch" placeholder="Please type product code and select..." class="form-control ui-autocomplete-input" autocomplete="off">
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
                                                        <th>Lote N º</th>
                                                        <th>Fecha de vencimiento</th>
                                                        <th>Costo unitario neto</th>
                                                        <th>Descuento</th>
                                                        <th>Impuesto</th>
                                                        <th>Total parcial</th>
                                                        <th><i class="dripicons-trash"></i></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                                <tfoot class="tfoot active">
                                                    <tr><th colspan="2">Total</th>
                                                    <th id="total-qty">0</th>
                                                    <th class="recieved-product-qty d-none"></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th id="total-discount">0.00</th>
                                                    <th id="total-tax">0.00</th>
                                                    <th id="total">0.00</th>
                                                    <th><i class="dripicons-trash"></i></th>
                                                </tr></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="hidden" name="total_qty">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="hidden" name="total_discount">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="hidden" name="total_tax">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="hidden" name="total_cost">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="hidden" name="item" value="0">
                                            <input type="hidden" name="order_tax" value="0.00">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="hidden" name="grand_total" value="0.00">
                                            <input type="hidden" name="paid_amount" value="0.00">
                                            <input type="hidden" name="payment_status" value="1">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Impuesto de pedidos</label>
                                            <div class="btn-group bootstrap-select form-control dropup"><button type="button" class="btn dropdown-toggle btn-default btn-light" data-toggle="dropdown" role="button" title="0%" aria-expanded="false"><span class="filter-option pull-left">0%</span>&nbsp;<span class="bs-caret"><span class="caret"></span></span></button><div class="dropdown-menu open" role="combobox" style="max-height: 663.215px; overflow: hidden; min-height: 0px; position: absolute; transform: translate3d(0px, -3px, 0px); top: 0px; left: 0px; will-change: transform;" x-placement="top-start"><div class="dropdown-menu inner" role="listbox" aria-expanded="false" style="max-height: 629.215px; overflow-y: auto; min-height: 0px;"><a tabindex="0" class="dropdown-item" data-original-index="0"><span class="dropdown-item-inner " data-tokens="null" role="option" tabindex="0" aria-disabled="false" aria-selected="false"><span class="text">Sin impuestos</span><span class="fa fa-check check-mark"></span></span></a><a tabindex="0" class="dropdown-item selected" data-original-index="1"><span class="dropdown-item-inner " data-tokens="null" role="option" tabindex="0" aria-disabled="false" aria-selected="true"><span class="text">0%</span><span class="fa fa-check check-mark"></span></span></a><a tabindex="0" class="dropdown-item" data-original-index="2"><span class="dropdown-item-inner " data-tokens="null" role="option" tabindex="0" aria-disabled="false" aria-selected="false"><span class="text">12%</span><span class="fa fa-check check-mark"></span></span></a></div></div><select class="form-control" name="order_tax_rate" tabindex="-98">
                                                <option value="0">Sin impuestos</option>
                                                                                                <option value="0">0%</option>
                                                                                                <option value="12">12%</option>
                                                                                            </select></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>
                                                <strong>Descuento</strong>
                                            </label>
                                            <input type="number" name="order_discount" class="form-control" step="any">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>
                                                <strong>Costo de envío</strong>
                                            </label>
                                            <input type="number" name="shipping_cost" class="form-control" step="any">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Nota</label>
                                            <lt-mirror contenteditable="false" style="display: none;" data-lt-linked="1"><lt-highlighter contenteditable="false" style="display: none;"><lt-div spellcheck="false" class="lt-highlighter__wrapper" style="width: 1121.79px !important; height: 131.823px !important; transform: none !important; transform-origin: 562.014px 67.0399px !important; zoom: 1 !important; margin-top: 31.7882px !important; margin-left: 1.11111px !important;"><lt-div class="lt-highlighter__scroll-element" style="top: 0px !important; left: 0px !important; width: 1121.79px !important; height: 131.823px !important;"></lt-div></lt-div></lt-highlighter><lt-div spellcheck="false" class="lt-mirror__wrapper notranslate" data-lt-scroll-top="0" data-lt-scroll-left="0" data-lt-scroll-top-scaled="0" data-lt-scroll-left-scaled="0" data-lt-scroll-top-scaled-and-zoomed="0" data-lt-scroll-left-scaled-and-zoomed="0" style="border: 1.11111px solid rgb(228, 230, 252) !important; border-radius: 4px !important; direction: ltr !important; font: 400 16px / 1.5 -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot; !important; font-synthesis: weight style small-caps !important; hyphens: manual !important; letter-spacing: normal !important; line-break: auto !important; margin: 30.6771px 0px 0px !important; padding: 6px 12px !important; text-align: start !important; text-decoration: none solid rgb(73, 80, 87) !important; text-indent: 0px !important; text-rendering: auto !important; text-transform: none !important; transform: none !important; transform-origin: 562.014px 67.0399px !important; unicode-bidi: normal !important; white-space: pre-wrap !important; word-spacing: 0px !important; overflow-wrap: break-word !important; writing-mode: horizontal-tb !important; zoom: 1 !important; -webkit-locale: auto !important; -webkit-rtl-ordering: logical !important; width: 1097.81px !important; height: 119.858px !important;"><lt-div class="lt-mirror__canvas" style="margin-top: 0px !important; margin-left: 0px !important; width: 1097.81px !important; height: 120px !important;"></lt-div></lt-div></lt-mirror><textarea rows="5" class="form-control" name="note" data-lt-tmp-id="lt-854675" spellcheck="false" data-gramm="false"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary" id="submit-btn">Enviar</button>
                                </div>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <table class="table table-bordered table-condensed totals">
            <tbody><tr><td><strong>Artículos</strong>
                <span class="pull-right" id="item">0(0)</span>
            </td>
            <td><strong>Total</strong>
                <span class="pull-right" id="subtotal">0.00</span>
            </td>
            <td><strong>Impuesto de pedidos</strong>
                <span class="pull-right" id="order_tax">0.00</span>
            </td>
            <td><strong>Orden de descuento</strong>
                <span class="pull-right" id="order_discount">0.00</span>
            </td>
            <td><strong>Costo de envío</strong>
                <span class="pull-right" id="shipping_cost">0.00</span>
            </td>
            <td><strong>Gran total</strong>
                <span class="pull-right" id="grand_total">0.00</span>
            </td>
        </tr></tbody></table>
    </div>
    <div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
        <div role="document" class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="modal-header" class="modal-title"></h5>
                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row modal-element">
                            <div class="col-md-4 form-group">
                                <label>Cantidad</label>
                                <input type="number" name="edit_qty" class="form-control" step="any">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Descuento por unidad</label>
                                <input type="number" name="edit_discount" class="form-control" step="any">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Costo unitario</label>
                                <input type="number" name="edit_unit_cost" class="form-control" step="any">
                            </div>
                                                        <div class="col-md-4 form-group">
                                <label>Tasa de impuesto</label>
                                <div class="btn-group bootstrap-select form-control"><button type="button" class="btn dropdown-toggle btn-link" data-toggle="dropdown" role="button" title="No Tax"><span class="filter-option pull-left">No Tax</span>&nbsp;<span class="bs-caret"><span class="caret"></span></span></button><div class="dropdown-menu open" role="combobox"><div class="dropdown-menu inner" role="listbox" aria-expanded="false"><a tabindex="0" class="dropdown-item selected" data-original-index="0"><span class="dropdown-item-inner " data-tokens="null" role="option" tabindex="0" aria-disabled="false" aria-selected="true"><span class="text">No Tax</span><span class="fa fa-check check-mark"></span></span></a><a tabindex="0" class="dropdown-item" data-original-index="1"><span class="dropdown-item-inner " data-tokens="null" role="option" tabindex="0" aria-disabled="false" aria-selected="false"><span class="text">0%</span><span class="fa fa-check check-mark"></span></span></a><a tabindex="0" class="dropdown-item" data-original-index="2"><span class="dropdown-item-inner " data-tokens="null" role="option" tabindex="0" aria-disabled="false" aria-selected="false"><span class="text">12%</span><span class="fa fa-check check-mark"></span></span></a></div></div><select name="edit_tax_rate" class="form-control selectpicker" tabindex="-98">
                                                                        <option value="0">No Tax</option>
                                                                        <option value="1">0%</option>
                                                                        <option value="2">12%</option>
                                                                    </select></div>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Unidad de producto</label>
                                <div class="btn-group bootstrap-select form-control"><button type="button" class="btn dropdown-toggle bs-placeholder btn-link" data-toggle="dropdown" role="button" title="Nothing selected"><span class="filter-option pull-left">Nothing selected</span>&nbsp;<span class="bs-caret"><span class="caret"></span></span></button><div class="dropdown-menu open" role="combobox"><div class="dropdown-menu inner" role="listbox" aria-expanded="false"></div></div><select name="edit_unit" class="form-control selectpicker" tabindex="-98">
                                </select></div>
                            </div>
                        </div>
                        <button type="button" name="update_btn" class="btn btn-primary">Actualizar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
