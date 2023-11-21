<style>
    * {
        font-size: 10px;
        line-height: 17px;
        font-family: 'Ubuntu', sans-serif;
        text-transform: capitalize;
    }

    .btn {
        padding: 7px 10px;
        text-decoration: none;
        border: none;
        display: block;
        text-align: center;
        margin: 7px;
        cursor: pointer;
    }

    .btn-info {
        background-color: #999;
        color: #FFF;
    }

    .btn-primary {
        background-color: #6449e7;
        color: #FFF;
        width: 100%;
    }

    td,
    th,
    tr,
    table {
        border-collapse: collapse;
    }

    tr {
        border-bottom: 1px dotted #ddd;
    }

    td,
    th {
        padding: 7px 0;
        width: 50%;
    }

    table {
        width: 100%;
    }

    tfoot tr th:first-child {
        text-align: left;
    }

    .centered {
        text-align: center;
        align-content: center;
    }

    small {
        font-size: 11px;
    }

    @media print {
        * {
            font-size: 12px;
            line-height: 20px;
        }

        td,
        th {
            padding: 5px 0;
        }

        .hidden-print {
            display: none !important;
        }

        @page {
            margin: 1.5cm 0.5cm 0.5cm;
        }

        @page: first {
            margin-top: 0.5cm;
        }


    }

    /* style del print imprimir solo id */
    @media print {
        body * {
            visibility: hidden;
        }

        #receipt-data,
        #receipt-data * {
            visibility: visible;
        }

    }
</style>

<div style="max-width:300px;margin:0 auto">
    <div class="hidden-print">
        <table>
            <tbody>
                <tr>
                    <td><a href="/lista-ventas" class="btn btn-info"><i class="fa fa-arrow-left"></i> Atrás</a> </td>
                    <td><button onclick="window.print();" class="btn btn-primary"><i class="dripicons-print"></i>
                            Impresión</button></td>
                </tr>
            </tbody>
        </table>
        <br>
    </div>

    <div id="receipt-data">
        <div class="centered">
            <table style="margin-top: -25px; border: none; margin-bottom: 10px;">
                <tbody>
                    <tr>
                        <td style="width: 25%;">
                            <img src="imagenes/maxclean.jpeg" height="40" width="70"
                                style="margin:10px 0; float: left; ">
                        </td>

                        <td style="width: 75%;">
                            <h2>MAXCLEAN</h2>

                            <p><strong>Dirección:</strong> {{ $empresa->direccion }}
                                <br>
                                <strong>Teléfono:</strong> {{ $empresa->telefono }}
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <table style="font-size:10px !important;border-collapse: unset; margin-top: -15px;" class="table-data">
            <tbody style="font-size:10px !important">
                <tr style="font-size:10px !important">
                    <td style="font-size:10px !important;width: auto;">
                        <strong>Fecha:</strong> {{ $venta->fecha }} &nbsp;&nbsp;
                    </td>
                    <td style="text-align:right;vertical-align:bottom;width: auto;">
                        <strong>Documento:</strong> {{ $venta->factura }}
                    </td>
                </tr>
            </tbody>
        </table>
        <div style="height: 3px"></div>
        <p style="font-size:10px !important; margin-top: -8px;">
            <strong>Identificación:</strong> {{ $venta->cliente->documento }}
        <div style="height: 3px"></div>
        <strong>Cliente:</strong> {{ $venta->cliente->nombre }}
        </p>
        <div class="centered">
            <p> <b> --------- Detalle de Venta --------- </b> </p>
        </div>

        <table style="font-size:11px !important; margin-top: -10px;" class="table-data">
            <tbody style="font-size:11px !important">

                @foreach ($detalle as $det)
                    <tr style="font-size:11px !important">
                        <td style="font-size:11px !important" colspan="3">
                            {{ $det->productoSucursal->producto }}
                            <br>{{ $det->cantidad }} x {{ number_format($det->precio, 2, ',', '') }}

                        </td>
                        <td style="text-align:right;vertical-align:bottom">{{ number_format($det->total, 2, ',', '') }}
                        </td>
                    </tr>
                @endforeach




                <!-- <tfoot> -->
                <tr>
                    <th colspan="2" style="text-align:left">Total</th>
                    <th style="text-align:right">{{ $venta->total - $venta->iva }}</th>
                </tr>
                <tr>
                    <th colspan="2" style="text-align:left">Iva</th>
                    <th style="text-align:right">{{ $venta->iva }}</th>
                </tr>
                <tr>
                    <th colspan="2" style="text-align:left">Orden de descuento</th>
                    <th style="text-align:right">{{ $venta->descuento }}</th>
                </tr>
                <tr>
                    <th colspan="2" style="text-align:left">Gran total</th>
                    <th style="text-align:right">{{ $venta->total }}</th>
                </tr>
                <!-- <tr>
                        <th class="centered" colspan="3">En palabras: <span>USD</span> <span>cuatro</span></th>
                    </tr> -->
            </tbody>
            <!-- </tfoot> -->
        </table>
        <table>
            <tbody>
                <tr style="background-color:#ddd;">
                    <td style="padding: 5px;width:100%;font-size:9px !important">Pagado por: &nbsp;
                        {{ $venta->pago->descripcion }}</td>

                </tr>


                <tr>
                    <td style="font-size:10px !important" class="centered" colspan="3">Gracias por Preferirnos.</td>
                </tr>
                <tr>
                    <td class="centered" colspan="3">

                        <img style="margin-top:10px;"
                            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAoIAAAAeAQMAAACCBe1HAAAABlBMVEX///8AAABVwtN+AAAAAXRSTlMAQObYZgAAAAlwSFlzAAAOxAAADsQBlSsOGwAAAFlJREFUSIntzLEJQCEMRVHBNpBVBNuAqwcywFslkNbia+MAv37dLS6nlQZCu9jYuyogp8IdPfJ2Js6getKs4qaaySj0l14LkD195JreKFKkSJEiRYoUKf4UP4ZrYm0rZ7o4AAAAAElFTkSuQmCC"
                            width="300" alt="barcode">
                        <p style="font-size:11px !important">{{ $venta->claveacceso }}</p>
                    </td>
                </tr>
            </tbody>
        </table>

    </div>
</div>
