<?php

namespace App\Http\Livewire;

use App\Models\EstadosCVModel;
use App\Models\ClientesModel;
use App\Models\SucursalesModel;
use App\Models\VentasModel;
use App\Models\VentasDetalleModel;
use App\Models\ProductosModel;
use App\Models\ProductoSucursalModel;
use App\Models\PagosModel;
use App\Models\TipoVentaModel;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Utils;
use App\Models\EmpresaModel;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;
use Dompdf\Options;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Intervention\Image\ImageManagerStatic as Image;
use App\Mail\EnviarFactura;
use Illuminate\Support\Facades\Mail;




class NuevaVenta extends Component
{

    public  $factura,
        $estado_factura,
        $pagos_id,
        $claveacceso,
        $fecha,
        $descuento,
        $iva,
        $base_iva,
        $base_sin_iva,
        $total,
        $estados_cv_id,
        $sucursales_id,
        $tipo_venta_id,
        $clientes_id,
        $users_id,
        $nota;

    public $ventaId;

    public $detalleVenta = [];

    //relaciones
    public  $estadosCV, $clientes, $sucursales, $pagos, $tipoVenta;

    //producto encontrado
    public $productDetalle;

    public $search = '';
    public $results = [];

    //modal agergar
    public $nombreAgrega,  $cantidadAgrega,  $costoAgrega, $tieneIvaAgrega, $stockAgrega, $idProductoSucursal;



    //totales
    public $totalCompra = 0, $totalIva = 0, $totalDescuento = 0, $totalItems = 0, $totalCantidad = 0;

    //editar detalle
    public $editarDetalleActive = false;

    public function render()
    {
        //varifica si esta logueado
        if (Auth::check()) {
            //optiene el usuario logueado
            $user = Auth::user();

            return view('livewire.nueva-venta');
        } else {
            return redirect()->to('/login');
        }
    }

    public function  mount()
    {

        date_default_timezone_set('America/Guayaquil');

        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad = 1;
        $this->productDetalle->costo = 0;
        $this->productDetalle->precio = 0;
        $this->productDetalle->nombre = '';

        $this->fecha = date('Y-m-d');

        $this->estadosCV = EstadosCVModel::where('tipo', 'VENTA')->get();
        $this->clientes = ClientesModel::where('estado', 1)->get();
        $this->sucursales = SucursalesModel::where('estado', 1)->get();
        $this->pagos = PagosModel::all();
        $this->tipoVenta = TipoVentaModel::all();

        $this->estados_cv_id = 4;
        $this->sucursales_id = 1;
        $this->tipo_venta_id = 1;
        $this->pagos_id = '01';
        $this->clientes_id = 1;

        $this->updatedSucursalesId(1);

        if (isset($_GET['ventaId'])) {
            $this->ventaId = $_GET['ventaId'];
            //$this->cargarCompra($this->ventaId);
        }
    }


    public function imprimir()
    {
        $this->emit('imprimir');
    }

    public function openModal()
    {
        $this->emit('openModal');
    }

    public function closeModal()
    {
        $this->emit('closeModal');
    }

    public function updatedSucursalesId($value)
    {
        $this->emit('loading');


        $this->sucursales_id = $value;

        if ($this->ventaId == null) {
            $sucrsal = SucursalesModel::where('id', $this->sucursales_id)->first();
            //agregar 0 a la izquierda
            $sucrsal->secuencial = str_pad($sucrsal->secuencial, 9, "0", STR_PAD_LEFT);
            $this->factura = $sucrsal->establecimiento . '-' . $sucrsal->punto_emision . '-' . $sucrsal->secuencial;
        }

        $this->emit('doneLoading');
    }

    public function updatedSearch($value)
    {

        if (strlen($value) > 2) { // Considerar la búsqueda cuando hay más de 2 caracteres.
            //si existe el caracter "-" separar la busqueda
            if (strpos($value, '-') !== false) {
                $codigo = explode('-', $value);
                $this->search = $codigo[0];
                //limpiar espacios
                $this->search = trim($this->search);
            }

            //buscar en la base de datos que no esten en la tabla detalle
            $this->results = ProductosModel::where('estado', 1)
                ->where('tipo_producto_id', 1)
                ->where('nombre', 'like', '%' . $this->search . '%')
                ->orWhere('codigo', 'like', '%' . $this->search . '%')
                ->take(5) // Limitar los resultados a 5
                ->get();

            //si solo hay un resultado
            if (count($this->results) == 1) {
                //busca el stock de la sucursal
                $productoSucursal = ProductoSucursalModel::where('sucursales_id', $this->sucursales_id)
                    ->where('productos_id', $this->results[0]->id)
                    ->first();

                if (!$productoSucursal) {
                    //message
                    session()->flash('message', 'El producto no tiene stock en la sucursal seleccionada.');
                } else {
                    $this->productDetalle = $this->results[0];

                    $this->nombreAgrega = $this->productDetalle->nombre;
                    $this->cantidadAgrega = 1;
                    $this->stockAgrega = $productoSucursal->cantidad;
                    $this->idProductoSucursal = $productoSucursal->id;
                    $this->costoAgrega = $this->productDetalle->precio;
                    $this->tieneIvaAgrega = $this->productDetalle->tiene_iva;

                    $ban = false;

                    //buscar si existe en el detalle
                    foreach ($this->detalleVenta as $key => $value) {
                        if ($value['codigo'] == $this->productDetalle->codigo) {
                            $ban = true;
                            $this->editCantidad($value['cantidad'] + 1, $this->productDetalle->codigo);
                            $this->search = '';
                        }
                    }
                    if ($ban == false) {
                        $this->editarDetalleActive = false;
                        $this->openModal();
                    }
                }
            }
        } else {
            $this->results = [];
        }
    }

    public function agregarDetalle()
    {
        //iva
        $iva = 0;
        $total = 0;


        if ($this->productDetalle->id == null) {
            session()->flash('messageError', 'Debe seleccionar un producto');
            return;
        }

        if ($this->cantidadAgrega <= 0) {
            session()->flash('messageError', 'La cantidad debe ser mayor a 0');
            return;
        }

        if ($this->costoAgrega < 0) {
            session()->flash('messageError', 'El costo debe ser mayor o igual a 0');
            return;
        }

        if ($this->cantidadAgrega > $this->stockAgrega) {
            session()->flash('messageError', 'La cantidad no puede ser mayor al stock');
            return;
        }

        $base = number_format($this->costoAgrega * $this->cantidadAgrega, 2, '.', '');

        //descuento
        $descuento = 0;

        if ($descuento > $base) {

            session()->flash('messageError', 'El descuento no puede ser mayor al costo');
            return;
        }

        //descuento
        $base = $base - $descuento;


        if ($this->tieneIvaAgrega == 1) {
            $iva = number_format($base * 0.12, 2, '.', '');
        }

        //total
        $total = ($base) + $iva;
        $detalle = array(
            'nombre' => $this->nombreAgrega,
            'codigo' => $this->productDetalle->codigo,
            'costo' => $this->costoAgrega,
            'stock' => $this->stockAgrega,
            'descuento' => $descuento,
            'iva' => $iva,
            'lote' => '',
            'fecha' => '',
            'cantidad' => $this->cantidadAgrega,
            'idProductoSucursal' => $this->idProductoSucursal, //id de la tabla producto_sucursal
            'compras_id' => 0,
            'productos_id' => $this->productDetalle->id,
            'total' => $total,
            'tiene_iva' => $this->tieneIvaAgrega
        );

        if ($this->editarDetalleActive == true) {

            foreach ($this->detalleVenta as $key => $value) {

                if ($value['codigo'] == $this->productDetalle->codigo) {
                    //reemplazar de un objeto
                    $this->detalleVenta[$key]['nombre'] = $this->nombreAgrega;
                    $this->detalleVenta[$key]['costo'] = $this->costoAgrega;
                    $this->detalleVenta[$key]['stock'] = $this->stockAgrega;
                    $this->detalleVenta[$key]['cantidad'] = $this->cantidadAgrega;
                    $this->detalleVenta[$key]['idProductoSucursal'] = $this->idProductoSucursal;
                    $this->detalleVenta[$key]['tiene_iva'] = $this->tieneIvaAgrega;
                    $this->detalleVenta[$key]['total'] = $total;
                    $this->detalleVenta[$key]['descuento'] = $descuento;
                    $this->detalleVenta[$key]['iva'] = $iva;
                }
            }
            $this->editarDetalleActive = false;
        } else {
            //agregar al array
            $this->detalleVenta[] = $detalle;
        }
        $this->search = '';
        $this->closeModal();
        $this->calcularTotales();
    }

    public function editCantidad($cantidad, $codigo)
    {


        if ($cantidad <= 0) {
            $cantidad = 1;
        }

        foreach ($this->detalleVenta as $key => $value) {
            if ($value['codigo'] == $codigo) {
                if ($cantidad > $this->detalleVenta[$key]['stock']) {
                    session()->flash('message', 'La cantidad no puede ser mayor al stock');
                    //borrar
                    $this->deleteDetalle($this->detalleVenta[$key]['codigo']);
                    $this->emit('doneLoading');
                    return;
                }

                //reemplazar de un objeto
                $this->detalleVenta[$key]['cantidad'] = $cantidad;
                //iva
                $iva = 0;
                $total = 0;
                $base = number_format($this->detalleVenta[$key]['costo'] * $this->detalleVenta[$key]['cantidad'], 2, '.', '');
                //descuento
                $descuento = number_format($this->detalleVenta[$key]['descuento'] * $this->detalleVenta[$key]['cantidad'], 2, '.', '');

                if ($descuento > $base) {
                    session()->flash('messageError', 'El descuento no puede ser mayor al costo');
                    return;
                }

                //descuento
                $base = $base - $descuento;

                if ($this->detalleVenta[$key]['tiene_iva'] == 1) {
                    $iva = number_format($base * 0.12, 2, '.', '');
                }
                //total
                $total = $base + $iva;
                $this->detalleVenta[$key]['total'] = $total;
                $this->detalleVenta[$key]['iva'] = $iva;
            }
        }

        $this->calcularTotales();
    }

    public function calcularTotales()
    {

        $this->totalCompra = 0;
        $this->totalIva = 0;
        $this->totalDescuento = 0;
        $this->totalItems = 0;
        $this->totalCantidad = 0;

        foreach ($this->detalleVenta as $key => $value) {
            $this->totalCompra += $value['total'];
            $this->totalIva += $value['iva'];
            $this->totalDescuento += $value['descuento'];
            $this->totalItems++;
            $this->totalCantidad += $value['cantidad'];
        }
    }

    public function deleteDetalle($codigo)
    {

        foreach ($this->detalleVenta as $key => $value) {
            if ($value['codigo'] == $codigo) {
                unset($this->detalleVenta[$key]);
            }
        }

        $this->calcularTotales();
    }

    public function editarDetalle($codigo)
    {



        $this->emit('loading');

        foreach ($this->detalleVenta as $key => $value) {
            if ($value['codigo'] == $codigo) {
                $this->editarDetalleActive = true;
                $this->nombreAgrega = $this->detalleVenta[$key]['nombre'];
                $this->cantidadAgrega = $this->detalleVenta[$key]['cantidad'];
                $this->idProductoSucursal = $this->detalleVenta[$key]['idProductoSucursal'];
                $this->stockAgrega = $this->detalleVenta[$key]['stock'];
                $this->costoAgrega = $this->detalleVenta[$key]['costo'];
                $this->tieneIvaAgrega = $this->detalleVenta[$key]['tiene_iva'];
                $this->productDetalle = ProductosModel::where('codigo', $codigo)->first();
                $this->openModal();
                $this->emit('doneLoading');
            }
        }
        $this->emit('doneLoading');
    }


    public function guardar()
    {

        $this->emit('loading');

        if (count($this->detalleVenta) == 0) {
            session()->flash('messageError', 'Debe agregar al menos un producto');
            $this->emit('doneLoading');
            return;
        }

        if ($this->clientes_id == null) {
            session()->flash('messageError', 'Debe seleccionar un cliente');
            $this->emit('doneLoading');
            return;
        }

        if ($this->pagos_id == null) {
            session()->flash('messageError', 'Debe seleccionar un tipo de pago');
            $this->emit('doneLoading');
            return;
        }

        if ($this->tipo_venta_id == null) {
            session()->flash('messageError', 'Debe seleccionar un tipo de venta');
            $this->emit('doneLoading');
            return;
        }

        if ($this->sucursales_id == null) {
            session()->flash('messageError', 'Debe seleccionar una sucursal');
            $this->emit('doneLoading');
            return;
        }



        //validate
        $this->validate([
            'fecha' => 'required',
            'clientes_id' => 'required',
            'factura' => 'required',
            'sucursales_id' => 'required',
        ]);

        $this->emit('loading');

        $empresa = EmpresaModel::first();
        $sucrsal = SucursalesModel::where('id', $this->sucursales_id)->first();

        $factura = explode('-', $this->factura);
        $claveacceso = '';

        if ($this->tipo_venta_id == 2) {



            //explode de la factura
            $this->factura = '100-100-' . $sucrsal->nota_venta;
        } else {

            $timestamp = strtotime($this->fecha);
            $new_date = date("d-m-Y", $timestamp);
            $claveacceso = Utils::claveAcceso(array(
                'fechaEmision' => (string)$new_date,
                'codDoc' => '01',
                'ruc' => $empresa->ruc,
                'ambiente' => (int)$empresa->ambiente,
                'estab' => $sucrsal->establecimiento,
                'ptoEmi' => $sucrsal->punto_emision,
                'secuencial' => $factura[2]
            ));
        }


        $this->emit('loading');
        $venta = new VentasModel();
        $venta->factura = $this->factura;
        $venta->estado_factura = 1;
        $venta->pagos_id = $this->pagos_id;
        $venta->claveacceso = $claveacceso;
        $venta->fecha = $this->fecha;
        $venta->descuento = $this->totalDescuento;
        $venta->iva = $this->totalIva;
        $venta->base_iva = $this->totalCompra;
        $venta->base_sin_iva = 0;
        $venta->total = $this->totalCompra + $this->totalIva;
        $venta->estados_cv_id = $this->estados_cv_id;
        $venta->sucursales_id = $this->sucursales_id;
        $venta->tipo_venta_id = $this->tipo_venta_id;
        $venta->clientes_id = $this->clientes_id;
        $venta->users_id = Auth::user()->id;
        $venta->nota = $this->nota;
        $venta->save();

        //actualizar secuencial
        if ($this->tipo_venta_id == 2) {
            $sucrsal->nota_venta = $sucrsal->nota_venta + 1;
            $sucrsal->save();
        } else {
            $sucrsal->secuencial = $sucrsal->secuencial + 1;
            $sucrsal->save();
        }


        //guardar detalle
        foreach ($this->detalleVenta as $key => $value) {
            $detalle = new VentasDetalleModel();
            $detalle->ventas_id = $venta->id;
            $detalle->producto_sucursal_id = $value['idProductoSucursal'];
            $detalle->cantidad = $value['cantidad'];
            $detalle->precio = $value['costo'];
            $detalle->tiene_iva = $value['tiene_iva'];
            $detalle->iva = $value['iva'];
            $detalle->total = $value['total'];
            $detalle->total_sin_impuestos = $value['total'] - $value['iva'];
            $detalle->descripcion  = '';
            $detalle->codigo = $value['codigo'];
            $detalle->save();

            //actualizar stock
            $productoSucursal = ProductoSucursalModel::where('sucursales_id', $this->sucursales_id)
                ->where('productos_id', $value['productos_id'])
                ->first();
            $productoSucursal->cantidad = $productoSucursal->cantidad - $value['cantidad'];
            $productoSucursal->save();
        }

        if ($this->tipo_venta_id == 1) {
            $this->emit('loading');
            $this->generaXML($venta->id, $venta->factura, $venta->claveacceso);
            $this->emit('doneLoading');
            session()->flash('message', 'Venta guardada correctamente');
        } else {
            session()->flash('message', 'Nota de venta guardada correctamente');

            $sucrsal->nota_venta = $sucrsal->nota_venta + 1;
            $sucrsal->save();
            //redirect a la nota de venta
            return redirect()->to('/recibo?id=' . $venta->id);
        }

        $this->limpiarTodo();
    }


    public function limpiarTodo()
    {

        date_default_timezone_set('America/Guayaquil');

        $this->emit('loading');

        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad = 1;
        $this->productDetalle->costo = 0;
        $this->productDetalle->precio = 0;
        $this->productDetalle->nombre = '';

        $this->fecha = date('Y-m-d');
        $this->estadosCV = EstadosCVModel::where('tipo', 'VENTA')->get();
        $this->clientes = ClientesModel::where('estado', 1)->get();
        $this->sucursales = SucursalesModel::where('estado', 1)->get();
        $this->pagos = PagosModel::all();
        $this->tipoVenta = TipoVentaModel::all();
        $this->estados_cv_id = 4;
        $this->sucursales_id = 1;
        $this->tipo_venta_id = 1;
        $this->pagos_id = '01';
        $this->clientes_id = 1;
        $this->updatedSucursalesId(1);
        $this->fecha = date('Y-m-d');
        $this->estados_cv_id = 1;
        $this->total = 0;
        $this->iva = 0;
        $this->detalleVenta = [];
        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad = 1;
        $this->productDetalle->costo = 0;
        $this->productDetalle->precio = 0;
        $this->productDetalle->nombre = '';
        $this->search = '';
        $this->results = [];
        $this->nombreAgrega = '';
        $this->cantidadAgrega = 1;
        $this->idProductoSucursal = 0;
        $this->stockAgrega = 0;
        $this->costoAgrega = 0;
        $this->tieneIvaAgrega = 0;
        $this->totalCompra = 0;
        $this->totalIva = 0;
        $this->totalDescuento = 0;
        $this->totalItems = 0;
        $this->totalCantidad = 0;
        $this->editarDetalleActive = false;
        $this->emit('doneLoading');
    }

    public function generaXML($idVenta, $numdocumento, $claveacceso)
    {


        $venta = VentasModel::where('id', $idVenta)->first();
        $datosEmpresa = EmpresaModel::where('id', 1)->first();
        $detallesVentas = VentasDetalleModel::with('productoSucursal')->where('ventas_id', $idVenta)->get();
        $cliente = ClientesModel::where('id', $venta->clientes_id)->first();
        $sucursal = SucursalesModel::where('id', $venta->sucursales_id)->first();



        $xmlFactura = '<?xml version="1.0" encoding="UTF-8"?><factura id="comprobante" version="1.1.0">';
        $xmlFactura .= '<infoTributaria>    ';
        //$xmlFactura .= '<ambiente>1</ambiente>    ';
        $xmlFactura .= '<ambiente>' . $datosEmpresa->ambiente . '</ambiente>    ';
        //$xmlFactura .= '<ambiente>1</ambiente>    ';
        $xmlFactura .= '<tipoEmision>1</tipoEmision>    ';
        $xmlFactura .= '<razonSocial>' . $datosEmpresa->razon_social . '</razonSocial>    ';
        $xmlFactura .= '<nombreComercial>' . $datosEmpresa->nombre_comercial . '</nombreComercial>    ';
        $xmlFactura .= '<ruc>' . $datosEmpresa->ruc . '</ruc>    ';
        $xmlFactura .= '<claveAcceso>' . $claveacceso . '</claveAcceso>    ';
        $xmlFactura .= '<codDoc>01</codDoc>    ';
        $xmlFactura .= '<estab>' . substr($numdocumento, 0, 3) . '</estab>    ';
        $xmlFactura .= '<ptoEmi>' . substr($numdocumento, 4, 3) . '</ptoEmi>    ';
        $xmlFactura .= '<secuencial>' . substr($numdocumento, 8, 9) . '</secuencial>    ';
        $xmlFactura .= '<dirMatriz>' . $datosEmpresa->direccion . '</dirMatriz>  ';

        // if($datosEmpresa->agente_retencion>0){
        //     $xmlFactura .= '<agenteRetencion>'.$datosEmpresa->agente_retencion.'</agenteRetencion>';
        // }
        if ($datosEmpresa->regimen == 'RIMPE') {
            $xmlFactura .= '<contribuyenteRimpe>CONTRIBUYENTE RÉGIMEN RIMPE</contribuyenteRimpe>';
        }





        // $xmlFactura .= $microempresa;
        // $xmlFactura .= $agenteretencion;
        $xmlFactura .= '</infoTributaria>  ';
        $xmlFactura .= '<infoFactura>    ';
        $date = date_create($venta->fecha);
        $xmlFactura .= '<fechaEmision>' . date_format($date, "d/m/Y") . '</fechaEmision>    ';
        $xmlFactura .= '<dirEstablecimiento>' . $sucursal->direccion . '</dirEstablecimiento>    ';
        $obligaContabilidad = (int)$datosEmpresa->obligado_contabilidad === 1 ? 'SI' : 'NO';
        $xmlFactura .= '<obligadoContabilidad>' . $obligaContabilidad . '</obligadoContabilidad>    ';
        $xmlFactura .= '<tipoIdentificacionComprador>' . $cliente->id_tipo_identificacion . '</tipoIdentificacionComprador>    ';
        $xmlFactura .= '<razonSocialComprador>' . $cliente->nombre . '</razonSocialComprador>    ';
        $xmlFactura .= '<identificacionComprador>' . $cliente->documento . '</identificacionComprador>    ';
        $xmlFactura .= '<direccionComprador>' . $cliente->direccion . '</direccionComprador>    ';
        $xmlFactura .= '<totalSinImpuestos>' . number_format((float)$venta->total / 1.12, 2, '.', '') . '</totalSinImpuestos>    ';
        $xmlFactura .= '<totalDescuento>' . $venta->descuento . '</totalDescuento>    ';
        $xmlFactura .= '<totalConImpuestos>';





        //redondea los datos a 2 decimales

        $baseImponible = number_format((float)$venta->total / 1.12, 2, '.', '');
        $iva = number_format((float)$baseImponible * 0.12, 2, '.', '');



        $xmlFactura .= '<totalImpuesto>        ';
        $xmlFactura .= '<codigo>2</codigo>        ';
        $xmlFactura .= '<codigoPorcentaje>2</codigoPorcentaje>        ';
        $xmlFactura .= '<baseImponible>' . number_format((float)$baseImponible, 2, '.', '') . '</baseImponible>        ';
        $xmlFactura .= '<tarifa>12</tarifa>        ';
        $xmlFactura .= '<valor>' . number_format((float)$iva, 2, '.', '') . '</valor>      ';
        $xmlFactura .= '</totalImpuesto>    ';


        $xmlFactura .= '</totalConImpuestos>    ';
        $xmlFactura .= '<importeTotal>' . number_format((float)$venta->total, 2, '.', '') . '</importeTotal>    ';
        $xmlFactura .= '<moneda>DOLAR</moneda>    ';
        $xmlFactura .= '<pagos>      ';

        $xmlFactura .= '<pago>        ';
        $xmlFactura .= '<formaPago>01</formaPago>        ';
        $xmlFactura .= '<total>' . number_format((float)$venta->total, 2, '.', '') . '</total>        ';
        $xmlFactura .= '<plazo>1</plazo>        ';
        $xmlFactura .= '<unidadTiempo>días</unidadTiempo>      ';
        $xmlFactura .= '</pago>    ';

        $xmlFactura .= '</pagos>  ';
        $xmlFactura .= '</infoFactura>  ';
        $xmlFactura .= '<detalles>    ';


        foreach ($detallesVentas as $key => $detalle_venta) {
            $porcentajeMulti = 0;
            $tarifa = '0.00';

            $dIva = 0;

            if ($detalle_venta->tiene_iva) {
                $dIva = 2;
            } else {
                $dIva = 0;
            }

            switch ((int)$dIva) {
                case '0':
                    $porcentajeMulti = 0.00;
                    $tarifa = '0.00';
                    break;
                case '2':
                    $porcentajeMulti = 0.12;
                    $tarifa = '12.00';
                    break;
                case '6':
                    $porcentajeMulti = 0.00;
                    $tarifa = '0.00';
                    break;
                case '7':
                    $porcentajeMulti = 0.00;
                    $tarifa = '0.00';
                    break;
                    // nuevo facdata

                case 0:
                    $porcentajeMulti = 0.00;
                    $tarifa = '0.00';
                    break;

                case 12:
                    $porcentajeMulti = 0.12;
                    $tarifa = '12.00';
                    break;
            }



            $products = ProductosModel::where('id', $detalle_venta->productoSucursal->productos_id)->first();

            $precioUnitario = (float)$detalle_venta->precio /  1.12;
            // $precioUniRedon=round($precioUni,2);
            //$precioUnitario=number_format($precioUniRedon,2,'.','');
            $base = (float)$precioUnitario * $detalle_venta->cantidad;


            $xmlFactura .= '<detalle>      ';
            $xmlFactura .= '<codigoPrincipal>' . $products->codigo . '</codigoPrincipal>      ';
            $xmlFactura .= '<descripcion>' . preg_replace("[\n|\r|\n\r]", "", $products->nombre) . '</descripcion>      ';
            $xmlFactura .= '<cantidad>' . $detalle_venta->cantidad . '</cantidad>      ';
            $xmlFactura .= '<precioUnitario>' . number_format((float)$precioUnitario, 2, '.', '') . '</precioUnitario>      ';
            $xmlFactura .= '<descuento>0.00</descuento>      ';
            $xmlFactura .= '<precioTotalSinImpuesto>' . number_format((float)($base), 2, '.', '') . '</precioTotalSinImpuesto>      ';
            $xmlFactura .= '<impuestos>        ';

            if ($detalle_venta->tiene_iva == 1) {

                $xmlFactura .= '<impuesto>          ';
                $xmlFactura .= '<codigo>2</codigo>          ';
                $xmlFactura .= '<codigoPorcentaje>2</codigoPorcentaje>          ';
                $xmlFactura .= '<tarifa>12</tarifa>          ';
                $xmlFactura .= '<baseImponible>' . number_format((float)($base), 2, '.', '') . '</baseImponible>          ';
                $xmlFactura .= '<valor>' . number_format((float)round((float)$base * 0.12, 2), 2, '.', '') . '</valor>        ';
                $xmlFactura .= '</impuesto>      ';
            } else {
                $xmlFactura .= '<impuesto>          ';
                $xmlFactura .= '<codigo>2</codigo>          ';
                $xmlFactura .= '<codigoPorcentaje>0</codigoPorcentaje>          ';
                $xmlFactura .= '<tarifa>0</tarifa>          ';
                $xmlFactura .= '<baseImponible>' . number_format((float)($base), 2, '.', '') . '</baseImponible>          ';
                $xmlFactura .= '<valor>0.00</valor>        ';
                $xmlFactura .= '</impuesto>      ';
            }


            $xmlFactura .= '</impuestos>    ';

            $xmlFactura .= '</detalle>  ';
        }




        $xmlFactura .= '</detalles>  ';
        $xmlFactura .= '<infoAdicional>    ';

        //if($customers->email!=''){
        $xmlFactura .= '<campoAdicional nombre="emailCliente">' . $cliente->email . '</campoAdicional>    ';
        // }else{
        //     $xmlFactura .= '<campoAdicional nombre="emailCliente">sincorreo@gmail.com</campoAdicional>    ';
        // }



        // if($payments->payment_note!=''){
        //     $xmlFactura .= '<campoAdicional nombre="NotaPago">'.$payments->payment_note.'</campoAdicional>    ';
        // }

        // if($payments->payment_type_2!='' && $payments->payment_type_2!=null){
        //     if($payments->payment_note_2!=''){
        //         $xmlFactura .= '<campoAdicional nombre="SegundaNotaPago">'.$payments->payment_note_2.'</campoAdicional>    ';
        //     }
        // }

        if ($venta->nota != '') {
            $xmlFactura .= '<campoAdicional nombre="NotaVenta">' . $venta->nota . '</campoAdicional>    ';
        }

        /*
        //Esta nota es solo para el cliente
        if($venta->staff_note!=''){
            $xmlFactura .= '<campoAdicional nombre="Nota">'.$venta->staff_note.'</campoAdicional>    ';
        }*/



        $xmlFactura .= '</infoAdicional></factura>';

        $factura = $numdocumento . "_FAC.xml";

        $path = Storage::path('public/xml/' . $datosEmpresa->ruc . '/');

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        //Eliminar si Existe
        if (file_exists($path . $factura)) {
            unlink($path . $factura);
        }

        $file = fopen($path . $factura, "a") or die("Problemas");
        fputs($file, $xmlFactura);
        fclose($file);

        $res = $this->firmaDocumentos($datosEmpresa->ambiente, $datosEmpresa->firma_electronica, $datosEmpresa->clave_firma, $numdocumento, $claveacceso);

        $this->claveacceso = $claveacceso;

        if ($res == 'OK') {
            $resSD = $this->subirDocumento($datosEmpresa->ambiente, $numdocumento, $datosEmpresa->ruc, $claveacceso, 'FAC');

            if ($resSD) {
                $this->bajarDocumento($datosEmpresa->ambiente, $claveacceso, $datosEmpresa->ruc, $numdocumento, 'FAC');

                $path = Storage::path('public/xml/' . $datosEmpresa->ruc . '/' . $claveacceso . '.xml');

                $ruta = Storage::path('public/xml/' . $datosEmpresa->ruc . '/' . $claveacceso . '.pdf');
                $xml = \simplexml_load_file($path);

                $output = $this->getpdfsriF($claveacceso, null);




                //$this->generaPDF2($xml,$claveacceso,$ruta);
            }
        }
    }



    public function firmaDocumentos($ambiente = 1, $firma, $clave, $docEntrada, $docSalida)
    {

        $datosEmpresa = EmpresaModel::where('id', 1)->first();

        //dd('public/xml/'.$datosEmpresa->ruc.'/'.$docEntrada.'_FAC.xml');

        if (Storage::exists('public/xml/' . $datosEmpresa->ruc . '/' . $docEntrada . '_FAC.xml')) {

            $xml = simplexml_load_file(storage_path('app/public/xml/' . $datosEmpresa->ruc . '/' . $docEntrada . '_FAC.xml'));
            $ns = $xml->getNamespaces(true);
            $rutaArchivo = storage_path('app/public/xml/' . $datosEmpresa->ruc . '/' . $docEntrada . '_FAC.xml');
            $rutaSalida = storage_path('app/public/xml/' . $datosEmpresa->ruc . '/');


            if (isset($ns['ds'])) {
                return 'OK';
            } else {
                if (function_exists("exec")) {
                    switch ($ambiente) {
                        case 1:
                            $resultado = exec("java -jar " . public_path() . "/sri/sri.jar " . public_path() . "/firmas/" . $datosEmpresa->ruc . '.p12' . " " . $clave . " " . $rutaArchivo . " " . $rutaSalida . " " . $docSalida . ".xml");
                            exec('chmod 777 -R ' . $rutaSalida);
                            //dd("java -jar ".public_path()."/sri/sri.jar ".public_path()."/firmas/".$firma." ".$clave." ".$rutaArchivo." ".$rutaSalida." ".$docSalida.".xml",$resultado);
                            break;
                        case 2:
                            $resultado = exec("java -jar " . public_path() . "/sri/sri.jar " . public_path() . "/firmas/" . $datosEmpresa->ruc . '.p12' . " " . $clave . " " . $rutaArchivo . " " . $rutaSalida . " " . $docSalida . ".xml");
                            exec('chmod 777 -R ' . $rutaSalida);
                            //dd("java -jar ".public_path()."/sri/sri.jar ".public_path()."/firmas/".$firma." ".$clave." ".$rutaArchivo." ".$rutaSalida." ".$docSalida.".xml",$resultado);
                            break;
                    }
                    return 'OK';
                } else {
                    return 'No Esta instalado el exec';
                }
            }
        } else {
            return 'No existe el XML';
        }
    }

    public function subirDocumento($ambiente, $xml, $bdcliente, $documento, $tipo)
    {

        try {
            $this->emit('loading');
            $txt_factura_xml = file_get_contents(Storage::path('public/xml/' . $bdcliente . '/' . $documento . '.xml'));
            if ($ambiente == 1) {
                $clienteSOAP = new \SoapClient('https://celcer.sri.gob.ec/comprobantes-electronicos-ws/RecepcionComprobantesOffline?wsdl');
            } elseif ($ambiente == 2) {
                $clienteSOAP = new \SoapClient('https://cel.sri.gob.ec/comprobantes-electronicos-ws/RecepcionComprobantesOffline?wsdl');
            } else {
                die('no soportado para esta empresa');
            }
            $resultado_metodo = $clienteSOAP->validarComprobante(array('xml' => $txt_factura_xml));
            $resultado_metodo_txt = print_r($resultado_metodo, true);
            $resultado_metodo_txt = addslashes($resultado_metodo_txt);
            ##tomo variables de respuesta
            $estado_control = '';
            $codigo_control = '';
            $informacionAdicional = '';
            $mensajeDevuelto = '';
            // print_r($resultado_metodo);
            if (isset($resultado_metodo->RespuestaRecepcionComprobante->estado))
                $estado_control = $resultado_metodo->RespuestaRecepcionComprobante->estado;
            if (isset($resultado_metodo->RespuestaRecepcionComprobante->comprobantes->comprobante->mensajes->mensaje->identificador)) {
                $codigo_control = $resultado_metodo->RespuestaRecepcionComprobante->comprobantes->comprobante->mensajes->mensaje->identificador;
            }
            if (isset($resultado_metodo->RespuestaRecepcionComprobante->comprobantes->comprobante->mensajes->mensaje->informacionAdicional)) {
                $informacionAdicional = $resultado_metodo->RespuestaRecepcionComprobante->comprobantes->comprobante->mensajes->mensaje->informacionAdicional;
            }
            if (isset($resultado_metodo->RespuestaRecepcionComprobante->comprobantes->comprobante->mensajes->mensaje->mensaje)) {
                $mensajeDevuelto = $resultado_metodo->RespuestaRecepcionComprobante->comprobantes->comprobante->mensajes->mensaje->mensaje;
            }
            if ($mensajeDevuelto == 'CLAVE ACCESO REGISTRADA') {
                $estado_control = 'RECIBIDA';
            }
            $doc = explode('_', $xml);

            $documento_update = VentasModel::where('factura', $xml)->first();

            switch ($estado_control) {
                case 'DEVUELTA':
                    //Guardamos el error
                    $documento_update->estado_factura = 'DEVUELTA';
                    $documento_update->numero_autorizacion = str_replace("'", " ", $informacionAdicional);
                    $documento_update->save();
                    return false;
                    break;
                case 'RECIBIDA':
                    //Preguntamos
                    $documento_update->estado_factura = 'RECIBIDA';
                    $documento_update->numero_autorizacion = '';
                    $documento_update->save();
                    return true;
                    break;
                default:
                    //Preguntamos
                    $documento_update->estado_factura = 'ERROR';
                    $documento_update->numero_autorizacion = str_replace("'", " ", $informacionAdicional);
                    $documento_update->save();
                    return false;
                    break;
            }
            $this->emit('doneLoading');
        } catch (\Exception $e) {
            $this->emit('doneLoading');
            return false;
        }
    }

    public function bajarDocumento($ambiente, $claveAcceso, $bdcliente, $documento, $tipo)
    {
        if ($ambiente == 1) {
            $clienteSOAP = new \SoapClient('https://celcer.sri.gob.ec/comprobantes-electronicos-ws/AutorizacionComprobantesOffline?wsdl');
        } elseif ($ambiente == 2) {
            $clienteSOAP = new \SoapClient('https://cel.sri.gob.ec/comprobantes-electronicos-ws/AutorizacionComprobantesOffline?wsdl');
        } else {
            die('no soportado para esta empresa');
        }
        $resultado_metodo = $clienteSOAP->autorizacionComprobante(array('claveAccesoComprobante' => $claveAcceso));
        $resultado_metodo_txt = print_r($resultado_metodo, true);
        $resultado_metodo_txt = addslashes($resultado_metodo_txt);
        // print_r($resultado_metodo);
        $estado = '';
        $comprobante = '';
        $xmlOriginal = '';
        $mensajeDevuelto = '';
        $informacionAdicional = '';
        if (isset($resultado_metodo->RespuestaAutorizacionComprobante->numeroComprobantes)) {
            if ($resultado_metodo->RespuestaAutorizacionComprobante->numeroComprobantes == 0) {
                $estado = 'NO EXISTE DOCUMENTO';
            }
        }
        if (isset($resultado_metodo->RespuestaAutorizacionComprobante->autorizaciones->autorizacion->estado)) {
            $estado = $resultado_metodo->RespuestaAutorizacionComprobante->autorizaciones->autorizacion->estado;
        }
        if (isset($resultado_metodo->RespuestaAutorizacionComprobante->autorizaciones->autorizacion)) {
            $xmlOriginal = $resultado_metodo->RespuestaAutorizacionComprobante->autorizaciones->autorizacion;
        }
        if (isset($resultado_metodo->RespuestaAutorizacionComprobante->autorizaciones->autorizacion->comprobante)) {
            $comprobante = $resultado_metodo->RespuestaAutorizacionComprobante->autorizaciones->autorizacion->comprobante;
        }
        if (isset($resultado_metodo->RespuestaAutorizacionComprobante->autorizaciones->autorizacion->mensajes->mensaje->informacionAdicional)) {
            $informacionAdicional = $resultado_metodo->RespuestaAutorizacionComprobante->autorizaciones->autorizacion->mensajes->mensaje->informacionAdicional;
        }
        if (isset($resultado_metodo->RespuestaAutorizacionComprobante->autorizaciones->autorizacion->mensajes->mensaje)) {
            $mensajeDevuelto = $resultado_metodo->RespuestaAutorizacionComprobante->autorizaciones->autorizacion->mensajes->mensaje->mensaje;
        }

        $documento_update = VentasModel::where('factura', $documento)->first();
        $doc = explode('_', $documento);

        if ($estado == 'NO AUTORIZADO') {

            $documento_update->estado_factura = 'NO AUTORIZADO';
            $documento_update->numero_autorizacion = str_replace("'", " ", $informacionAdicional);
            $documento_update->save();
        } else if (strlen($claveAcceso) == 0) {

            $documento_update->estado_factura = 'NO AUTORIZADO';
            $documento_update->numero_autorizacion = str_replace("'", " ", $mensajeDevuelto);
            $documento_update->save();
        } else if ($estado == 'NO EXISTE DOCUMENTO') {

            $documento_update->estado_factura = 'NO AUTORIZADO';
            $documento_update->numero_autorizacion = 'No Existe el numero de autorizacion en el SRI';
            $documento_update->save();
        } else if ($estado == 'RECHAZADA') {
            $documento_update->estado_factura = 'RECHAZADA';
            $documento_update->numero_autorizacion = 'DOCUMENTO RECHAZADO';
            $documento_update->save();
        } else {

            $documento_update->estado_factura = 'AUTORIZADO';
            $documento_update->numero_autorizacion = $claveAcceso;
            $documento_update->descargada = 1;
            $documento_update->save();

            $general_settins = EmpresaModel::where('id', 1)->first();

            $path = Storage::path('public/xml/' . $general_settins->ruc . '/');
            $fac = $claveAcceso . ".xml";

            if (Storage::exists('public/xml/' . $general_settins->ruc . '/' . $claveAcceso . '.xml')) {
                unlink($path . $fac);
            }

            //XML SRI FACDATA
            $file = fopen($path . $fac, "a") or die("Problemas");
            fputs($file, $comprobante);
            fclose($file);

            //XML SRI ORIGINAL
            $xmlOriginalLimpio = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8" standalone="yes"?><autorizacion></autorizacion>');
            $xmlOriginal = json_decode(json_encode($xmlOriginal), true);
            $this->array_to_xml($xmlOriginal, $xmlOriginalLimpio);
            $xmlOriginalLimpio->asXML($path . $claveAcceso . "_AUT.xml");


            //ya esta autorizado y valido q tenga info el xml descargado

            // $this->getpdfall(array('param1'=>$bdcliente));

        }
    }



    public function getpdfsriF($nro_clave_acceso, $param = array())
    {

        //verifica si existe la ruta del xml en el storage

        $datosEmpresa = EmpresaModel::where('id', 1)->first();

        if (Storage::exists('public/xml/' . $datosEmpresa->ruc . '/' . $nro_clave_acceso . '.xml')) {
            $xml = simplexml_load_file(storage_path('app/public/xml/' . $datosEmpresa->ruc . '/' . $nro_clave_acceso . '.xml'));

            $clave_acceso = (string) $xml->infoTributaria->claveAcceso;
            $razonSocial = (string) $xml->infoTributaria->razonSocial;
            $dirMatriz = (string) $xml->infoTributaria->dirMatriz;
            $dirEstablecimiento = (string) $xml->infoFactura->dirEstablecimiento;
            $contribuyenteEspecial = (string) $xml->infoFactura->contribuyenteEspecial;
            $obligadoContabilidad = (string) $xml->infoFactura->obligadoContabilidad;
            $microempresa = isset($xml->infoTributaria->regimenMicroempresas) ? (string) $xml->infoTributaria->regimenMicroempresas : '';
            $contribuyenteRimpe = isset($xml->infoTributaria->contribuyenteRimpe) ? (string) $xml->infoTributaria->contribuyenteRimpe : '';
            $agenteretencion = isset($xml->infoTributaria->agenteRetencion) ? (string) $xml->infoTributaria->agenteRetencion : '';
            $ruc = (string) $xml->infoTributaria->ruc;
            $estab = (string) $xml->infoTributaria->estab;
            $ptoEmi = (string) $xml->infoTributaria->ptoEmi;
            $secuencial = (string) $xml->infoTributaria->secuencial;
            $ambiente = (string) $xml->infoTributaria->ambiente;
            $razonSocialComprador = (string) $xml->infoFactura->razonSocialComprador;
            $direccionComprador = (string) $xml->infoFactura->direccionComprador;
            $identificacionComprador = (string) $xml->infoFactura->identificacionComprador;
            $fechaEmision = (string) $xml->infoFactura->fechaEmision;
            $totalSinImpuestos = (string) $xml->infoFactura->totalSinImpuestos;
            $totalDescuento = (string) $xml->infoFactura->totalDescuento;
            $propina = (string) $xml->infoFactura->propina;
            $importeTotal = (string) $xml->infoFactura->importeTotal;
            $detalles = $xml->detalles->detalle;
            $totalConImpuestos = $xml->infoFactura->totalConImpuestos;
            $pagos = $xml->infoFactura->pagos;
            $infoAdicional = $xml->infoAdicional;
            //Forma de Pago en letras
        } else {
            exit('No existe el XML. getpdfsriF');
        }






        //Consultar logo
        $path = asset('imagenes/maxclean.jpeg');


        $number = $clave_acceso;
        $generator = new BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($number, $generator::TYPE_CODE_128, 3, 50);

        // Crear una imagen a partir del código de barras
        $image = Image::make($barcode);

        // Añadir el número debajo del código de barras
        $image->text($number, 10, 60, function ($font) {
            $font->size(20);
            $font->color('#000000');
        });

        // Guardar la imagen en el sistema de archivos
        $barcodePath = 'barcodes/' . $number . '.png';
        Storage::disk('public')->put($barcodePath, (string) $image->encode());

        $pathBarcode = asset('storage/barcodes/' . $clave_acceso . '.png');

        $html = '<!DOCTYPE html>';
        $html .= '<html>';
        $html .= '<head>';
        $html .= '<meta charset="utf-8">';
        $html .= '<meta http-equiv="X-UA-Compatible" content="IE=edge">';
        $html .= '<title>Facturacion Electronica</title>';
        $html .= '<style type="text/css">';
        $html .= 'body {font-family: Delicious, sans-serif;font-size: 9px;}';
        $html .= '.bordeLinea {float:left;width: 50%;}';
        $html .= '.borde {border-radius: 20px 20px 20px 20px;-moz-border-radius: 20px 20px 20px 20px;-webkit-border-radius: 20px 20px 20px 20px;border: 1px solid #000000;}';
        $html .= '.bordeCuadrado{border: 1px solid #000000;}';
        $html .= 'label {margin-left: 20px;padding-bottom: 30px;padding-top: 30px;}';
        $html .= '.bordeTabla{border-collapse: collapse;text-align: center;}';
        $html .= '.bordeTablaLeft{border-collapse: collapse;}';
        $html .= '.bordeTabla tr td{border: 1px solid black;}';
        $html .= '.bordeTablaLeft tr td{border: 1px solid black;}';
        $html .= '.imgBarcode{width:300px;height:50px;margin-left:15px}';
        $html .= '.imgLogo{width:200px;margin-left: 60px;  margin-top: 10px;max-height: 120px;}';
        $html .= '.txtDerecha{text-align: right;}';
        $html .= '.infoAdicional{margin-left:15px}';
        $html .= 'td {padding: 2px;}';
        $html .= '#footer {padding-top:5px 0; border-top: 1px solid; width:100%; position: fixed; left: 0; bottom: 0;}
                #footer .fila td {text-align:left; width:100%;}
                #footer .fila td span {font-size: 10px; color: #334373;}';
        $html .= '</style>';
        $html .= '</head>';
        $html .= '<body>';
        $html .= '    <div>';
        $html .= '        <div style="float:left;width: 48%;margin-right: 15px;">';
        $html .= '        <div style="height: 130px">';
        $html .= '            <img alt="SIN LOGO" class="imgLogo" src="' . $path . '" /><br><br><br><br>';
        $html .= '        </div>';
        $html .= '        <div class="borde" style="height: 140px">';
        $html .= '            <br><label>' . $razonSocial . '</label><br><br>';
        $html .= '            <label>Dir Matriz: ' . $dirMatriz . '</label><br><br>';
        $html .= '            <label>Dir Sucursal: ' . $dirEstablecimiento . '</label><br><br>';
        // if($ruc=="1891758584001"){
        //     $html.='        &nbsp;&nbsp;&nbsp;&nbsp;<label><strong>Agente de Retención</strong> Resolución N° 1</label><br><br>';
        //     $html.='        &nbsp;&nbsp;&nbsp;&nbsp;<label><strong>Contribuyente Régimen Microempresa</strong></label><br><br>';
        // }
        if (strlen($contribuyenteEspecial) > 0)
            $html .= '            <label>Contribuyente Especial Nro ' . $contribuyenteEspecial . '</label><br>';
        if (strlen($obligadoContabilidad) > 0) {
            $html .= '            <label>OBLIGADO A LLEVAR CONTABILIDAD: ' . $obligadoContabilidad . '</label><br><br>';
        }
        if ($microempresa != '') {
            $html .= '            <label> ' . $microempresa . '</label><br><br>';
        }
        if ($contribuyenteRimpe != '') {
            $html .= '            <label> ' . $contribuyenteRimpe . '</label><br><br>';
        }
        if ($agenteretencion != '') {
            $html .= '            <label>AGENTE DE RETENCIÓN RESOLUCIÓN N° ' . $agenteretencion . '</label><br>';
        }
        $html .= '        </div>';
        $html .= '    </div>';
        $html .= '    <div style="float:left;width: 48%;height:270px;border: 1px solid #000000;border-radius: 20px 20px 20px 20px;">';
        $html .= '        <br><b><label style="font-size:12px;">R.U.C.: ' . $ruc . '</label></b><br><br>';
        $html .= '        <b><label style="font-size:14px;">F A C T U R A</label></b><br><br>';
        $html .= '        <label>No. ' . $estab . '-' . $ptoEmi . '-' . $secuencial . '</label><br><br>';
        $html .= '        <label>NÚMERO DE AUTORIZACIÓN:</label><br><br>';
        $html .= '        <label style="font-size:8px;">' . $clave_acceso . '</label><br><br>';
        if ($ambiente == 1) {
            $html .= '        <label>AMBIENTE: PRUEBAS</label><br><br>';
        } else {
            $html .= '        <label>AMBIENTE: PRODUCCION</label><br><br>';
        }
        $html .= '        <label>EMISIÓN: NORMAL</label><br><br>';
        $html .= '        <b><label>CLAVE DE ACCESO:</label></b><br><br>';
        $html .= '        <img alt="ERROR" class="imgBarcode" src="' . $pathBarcode . '" /><br><br><br><br>';
        $html .= '    </div>';
        $html .= '</div>';
        $html .= '<div style="clear:both"></div>';
        $html .= '<br>';
        $html .= '<div class="bordeCuadrado">';
        $html .= '    <table width="100%">';
        $html .= '        <tr>';
        $html .= '            <td><b>Razón Social / Nombres y Apellidos:</b> ' . $razonSocialComprador . '</td>';
        $html .= '            <td></td>';
        $html .= '            <td><b>Identificación:</b> ' . $identificacionComprador . '</td>';
        $html .= '        </tr>';
        $html .= '        <tr>';
        $html .= '            <td><b>Fecha Emisión:</b> ' . $fechaEmision . '</td>';
        $html .= '            <td></td>';
        $html .= '            <td><b>Guía Remisión:</b> </td>';
        $html .= '        </tr>';
        $html .= '        <tr>';
        $html .= '            <td><b>Dirección:</b> ' . $direccionComprador . '</td>';
        $html .= '            <td></td>';
        $html .= '            <td></td>';
        $html .= '        </tr>';
        $html .= '    </table>';
        $html .= '</div>';
        $html .= '<br>';
        $html .= '<div>';
        $html .= '    <table width="100%" class="bordeTabla">';
        $html .= '        <tr>';
        $html .= '            <td>Cod. Principal</td>';
        $html .= '            <td>Cod. Auxiliar</td>';
        $html .= '            <td>Cantidad</td>';
        $html .= '            <td>Descripción</td>';
        if ($ruc === '1891745466001') {
            $html .= '            <td>Detalle Adicional</td>';
        }
        $html .= '            <td>Precio Unitario</td>';
        $html .= '            <td>Subsidio</td>';
        $html .= '            <td>Precio Sin Subsidio</td>';
        $html .= '            <td>Descuento</td>';
        $html .= '            <td>Precio Total</td>';
        $html .= '        </tr>';

        foreach ($detalles as $dtprod) {
            $html .= '        <tr>';
            $html .= '            <td>' . (string) $dtprod->codigoPrincipal . '</td>';
            $html .= '            <td>' . (string) $dtprod->codigoAuxiliar . '</td>';
            $html .= '            <td>' . (string) $dtprod->cantidad . '</td>';
            $html .= '            <td>' . (string) $dtprod->descripcion . '</td>';
            if ($ruc === '1891745466001') {
                $html .= '            <td>' . (string) $dtprod->unidadMedida . '</td>';
            }
            $html .= '            <td>' . (string) $dtprod->precioUnitario . '</td>';
            $html .= '            <td>0.00</td>';
            $html .= '            <td>0.00</td>';
            $html .= '            <td>' . (string) $dtprod->descuento . '</td>';
            $html .= '            <td>' . (string) $dtprod->precioTotalSinImpuesto . '</td>';
            $html .= '        </tr>';
        }

        $html .= '    </table>';
        $html .= '</div>';
        $html .= '<br>';
        $html .= '<div>';
        $html .= '    <div style="float:left;width: 58%;margin-right: 15px;">';
        $html .= '        <div class="bordeCuadrado">';
        $html .= '            <br>  <b class="infoAdicional">Información Adicional</b><br><br>';
        $html .= '            <table width="100%">';

        foreach ($infoAdicional->campoAdicional as $value) {
            /*if(strlen($microempresa)>0) {
                if ((string)$value['nombre'] !== 'REGIMEN') {
                    $html.='                <tr>';
                    $html.='                    <td>'.(string)$value['nombre'].': </td>';
                    $html.='                    <td>'.(string)$value.'</td>';
                    $html.='                </tr>';
                }
            } else {
                $html.='                <tr>';
                $html.='                    <td>'.(string)$value['nombre'].': </td>';
                $html.='                    <td>'.(string)$value.'</td>';
                $html.='                </tr>';
            }*/
            $html .= '                <tr>';
            $html .= '                    <td>' . (string)$value['nombre'] . ': </td>';
            $html .= '                    <td>' . (string)$value . '</td>';
            $html .= '                </tr>';
        }

        $html .= '            </table>';
        $html .= '        </div>';
        $html .= '        <br>';
        $html .= '        <table width="100%" class="bordeTabla">';
        $html .= '            <tr>';
        $html .= '                <td>Forma de Pago</td>';
        $html .= '                <td>Total</td>';
        $html .= '                <td>Plazo</td>';
        $html .= '                <td>Tiempo</td>';
        $html .= '            </tr>';

        foreach ($pagos->pago as $value) {
            $html .= '            <tr>';
            $html .= '                <td>' . $value->formaPago . '</td>';
            $html .= '                <td>' . $value->total . '</td>';
            $html .= '                <td>' . $value->plazo . '</td>';
            $html .= '                <td>' . $value->unidadTiempo . '</td>';
            $html .= '            </tr>';
        }

        $html .= '        </table>';
        $html .= '    </div>';

        //Valores totales
        $subtotal12 = 0.00;
        $subtotal0 = 0.00;
        $subtotalNoObj = 0.00;
        $subtotalExento = 0.00;
        $ivatotal = 0.00;
        $icetotal = 0.00;

        foreach ($totalConImpuestos->totalImpuesto as $value) {
            if ($value->codigo == 2) {
                switch ($value->codigoPorcentaje) {
                    case 0:
                        $subtotal0 += (float) $value->baseImponible;
                        $ivatotal += (float) $value->valor;
                        break;
                    case 2:
                        $subtotal12 += (float) $value->baseImponible;
                        $ivatotal += (float) $value->valor;
                        break;
                    case 3:
                        $icetotal += (float) $value->valor;
                        break;
                    case 6:
                        $subtotalNoObj += (float) $value->baseImponible;
                        $ivatotal += (float) $value->valor;
                        break;
                    case 7:
                        $subtotalExento += (float) $value->baseImponible;
                        $ivatotal += (float) $value->valor;
                        break;
                }
            }
        }

        //$html.='    <div style="float:left;width: 38%;margin-left: 480px;">';
        $html .= '    <div style="float:rigth;width: 38%;margin-left: 490px;">';
        //$html.='      <table width="80%" class="bordeTablaLeft">';
        $html .= '        <table width="80%" class="bordeTablaLeft">';
        $html .= '            <tr>';
        $html .= '                <td>SUBTOTAL 12%</td>';
        $html .= '                <td class="txtDerecha">' . number_format((float)$subtotal12, 2, '.', '') . '</td>';
        $html .= '            </tr>';
        $html .= '            <tr>';
        $html .= '                <td>SUBTOTAL IVA 0%</td>';
        $html .= '                <td class="txtDerecha">' . number_format((float)$subtotal0, 2, '.', '') . '</td>';
        $html .= '            </tr>';
        $html .= '            <tr>';
        $html .= '                <td>SUBTOTAL NO OBJETO IVA</td>';
        $html .= '                <td class="txtDerecha">' . number_format((float)$subtotalNoObj, 2, '.', '') . '</td>';
        $html .= '            </tr>';
        $html .= '            <tr>';
        $html .= '                <td>SUBTOTAL EXENTO IVA</td>';
        $html .= '                <td class="txtDerecha">' . number_format((float)$subtotalExento, 2, '.', '') . '</td>';
        $html .= '            </tr>';
        $html .= '            <tr>';
        $html .= '                <td>SUBTOTAL SIN IMPUESTOS</td>';
        $html .= '                <td class="txtDerecha">' . number_format((float)$totalSinImpuestos, 2, '.', '') . '</td>';
        $html .= '            </tr>';
        $html .= '            <tr>';
        $html .= '                <td>DESCUENTO</td>';
        $html .= '                <td class="txtDerecha">' . number_format((float)$totalDescuento, 2, '.', '') . '</td>';
        $html .= '            </tr>';
        $html .= '            <tr>';
        $html .= '                <td>ICE</td>';
        $html .= '                <td class="txtDerecha">' . number_format((float)$icetotal, 2, '.', '') . '</td>';
        $html .= '            </tr>';
        $html .= '            <tr>';
        $html .= '                <td>IVA 12%</td>';
        $html .= '                <td class="txtDerecha">' . number_format((float)$ivatotal, 2, '.', '') . '</td>';
        $html .= '            </tr>';
        $html .= '            <tr>';
        $html .= '                <td>IRBPNR</td>';
        $html .= '                <td class="txtDerecha">0.00</td>';
        $html .= '            </tr>';
        $html .= '            <tr>';
        $html .= '                <td>PROPINA</td>';
        $html .= '                <td class="txtDerecha">' . number_format((float)$propina, 2, '.', '') . '</td>';
        $html .= '            </tr>';
        $html .= '            <tr>';
        $html .= '                <td>VALOR TOTAL</td>';
        $html .= '                <td class="txtDerecha">' . number_format((float)$importeTotal, 2, '.', '') . '</td>';
        $html .= '            </tr>';
        $html .= '        </table>';
        $html .= '    </div>';
        $html .= '</div>';
        $html .= '<div style="clear:both"></div>';
        $html .= '<page_footer>
                    <table id="footer">
                        <tr class="fila">
                            <td>
                                <span>MAXCLEAN</span>
                            </td>
                        </tr>
                    </table>
                </page_footer>';
        $html .= '</body>';
        $html .= '</html>';
        // Instanciamos un objeto de la clase DOMPDF.

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $pdf = new Dompdf($options);
        $pdf->setPaper('A4', 'portrait');
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->render();

        $output = $pdf->output();
        $directory = 'public/xml/' . $datosEmpresa->ruc;
        $filePath = $directory . '/' . $clave_acceso . '.pdf';

        // Asegurarse de que el directorio exista
        Storage::makeDirectory($directory);

        // Guardar el PDF en el sistema de archivos de Laravel
        Storage::put($filePath, $output);

        // Obtener la ruta absoluta al archivo, si es necesario
        $rutaAbsoluta = Storage::path($filePath);

        //
        $datosFactura = VentasModel::with('cliente')->where('claveacceso', $clave_acceso)->first();



        $data = new \stdClass();

        $data->cliente = $datosFactura->cliente->nombre;
        $data->documento = $datosFactura->cliente->documento;
        $data->factura = $datosFactura->factura;
        $data->clave_acceso =    $datosFactura->claveacceso;
        $data->pdf = $rutaAbsoluta;




        //envia el correo con la clave
        try {
            //adjunta el pdf y pasarle la data  a EnviarFactura
            $correo =  Mail::to($datosFactura->cliente->email)->send(new EnviarFactura($data));
            $this->imprimir();
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }


    public function array_to_xml($array, &$xml_user_info)
    {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                if (!is_numeric($key)) {
                    $subnode = $xml_user_info->addChild("$key");
                    $this->array_to_xml($value, $subnode);
                } else {
                    $subnode = $xml_user_info->addChild("item$key");
                    $this->array_to_xml($value, $subnode);
                }
            } else {
                if ($key == 'comprobante')
                    $xml_user_info->addChild("$key", "<![CDATA[$value]]>");
                else
                    $xml_user_info->addChild("$key", "$value");
            }
        }
    }
}
