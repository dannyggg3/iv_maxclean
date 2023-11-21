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
    public $nombreAgrega,  $cantidadAgrega,  $costoAgrega, $tieneIvaAgrega, $stockAgrega, $idProductoSucursal ;



    //totales
    public $totalCompra = 0, $totalIva = 0, $totalDescuento = 0, $totalItems=0, $totalCantidad=0;

    //editar detalle
    public $editarDetalleActive = false;

    public function render()
    {
        //varifica si esta logueado
        if(Auth::check()){
            //optiene el usuario logueado
            $user = Auth::user();

            return view('livewire.nueva-venta');

        }else{
            return redirect()->to('/login');
        }

    }

    public function  mount(){

        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad=1;
        $this->productDetalle->costo=0;
        $this->productDetalle->precio=0;
        $this->productDetalle->nombre='';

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

        if(isset($_GET['ventaId'])){
            $this->ventaId = $_GET['ventaId'];
            //$this->cargarCompra($this->ventaId);
        }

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

        if($this->ventaId == null){
            $sucrsal= SucursalesModel::where('id', $this->sucursales_id)->first();
            //agregar 0 a la izquierda
            $sucrsal->secuencial = str_pad($sucrsal->secuencial, 9, "0", STR_PAD_LEFT);
            $this->factura = $sucrsal->establecimiento.'-'.$sucrsal->punto_emision.'-'.$sucrsal->secuencial;
        }

        $this->emit('doneLoading');
    }

    public function updatedSearch($value)
    {

        if(strlen($value) > 2){ // Considerar la búsqueda cuando hay más de 2 caracteres.
            //si existe el caracter "-" separar la busqueda
            if(strpos($value, '-') !== false){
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
            if(count($this->results) == 1){
                //busca el stock de la sucursal
                $productoSucursal = ProductoSucursalModel::where('sucursales_id', $this->sucursales_id)
                                    ->where('productos_id', $this->results[0]->id)
                                    ->first();

                if(!$productoSucursal){
                    //message
                    session()->flash('message', 'El producto no tiene stock en la sucursal seleccionada.');
                }else{
                    $this->productDetalle = $this->results[0];

                    $this->nombreAgrega = $this->productDetalle->nombre;
                    $this->cantidadAgrega = 1;
                    $this->stockAgrega = $productoSucursal->cantidad;
                    $this->idProductoSucursal = $productoSucursal->id;
                    $this->costoAgrega = $this->productDetalle->precio;
                    $this->tieneIvaAgrega = $this->productDetalle->tiene_iva;

                    $ban=false;

                    //buscar si existe en el detalle
                    foreach ($this->detalleVenta as $key => $value) {
                        if($value['codigo'] == $this->productDetalle->codigo){
                            $ban=true;
                            $this->editCantidad($value['cantidad']+1, $this->productDetalle->codigo);
                            $this->search = '';
                        }
                    }
                    if($ban == false){
                        $this->editarDetalleActive = false;
                        $this->openModal();
                    }
                }
            }
        } else {
            $this->results = [];
        }
    }

    public function agregarDetalle(){
        //iva
        $iva = 0;
        $total=0;


        if($this->productDetalle->id == null){
            session()->flash('messageError','Debe seleccionar un producto');
            return;
        }

        if($this->cantidadAgrega <= 0){
            session()->flash('messageError','La cantidad debe ser mayor a 0');
            return;
        }

        if($this->costoAgrega < 0){
            session()->flash('messageError','El costo debe ser mayor o igual a 0');
            return;
        }

        if($this->cantidadAgrega > $this->stockAgrega){
            session()->flash('messageError','La cantidad no puede ser mayor al stock');
            return;
        }

        $base= number_format($this->costoAgrega * $this->cantidadAgrega, 2, '.', '');

         //descuento
         $descuento = 0;

         if($descuento > $base){

            session()->flash('messageError','El descuento no puede ser mayor al costo');
            return;

         }

        //descuento
        $base = $base - $descuento;


        if($this->tieneIvaAgrega == 1){
            $iva = number_format($base * 0.12, 2, '.', '');
        }

        //total
        $total = ($base) + $iva;
        $detalle=array(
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

        if($this->editarDetalleActive == true){

            foreach ($this->detalleVenta as $key => $value) {

                if($value['codigo'] == $this->productDetalle->codigo){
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
        }else{
            //agregar al array
            $this->detalleVenta[] = $detalle;
        }
        $this->search = '';
        $this->closeModal();
        $this->calcularTotales();
    }

    public function editCantidad( $cantidad,$codigo){


        if($cantidad <= 0){
            $cantidad = 1;
        }

            foreach ($this->detalleVenta as $key => $value) {
                if($value['codigo'] == $codigo){
                    if($cantidad > $this->detalleVenta[$key]['stock']){
                        session()->flash('message','La cantidad no puede ser mayor al stock');
                        //borrar
                        $this->deleteDetalle($this->detalleVenta[$key]['codigo']);
                        $this->emit('doneLoading');
                        return;
                    }

                    //reemplazar de un objeto
                    $this->detalleVenta[$key]['cantidad'] = $cantidad;
                    //iva
                    $iva = 0;
                    $total=0;
                    $base= number_format($this->detalleVenta[$key]['costo'] * $this->detalleVenta[$key]['cantidad'], 2, '.', '');
                    //descuento
                    $descuento = number_format( $this->detalleVenta[$key]['descuento'] * $this->detalleVenta[$key]['cantidad'], 2, '.', '');

                    if($descuento > $base){
                        session()->flash('messageError','El descuento no puede ser mayor al costo');
                        return;
                    }

                    //descuento
                    $base = $base - $descuento;

                    if($this->detalleVenta[$key]['tiene_iva'] == 1){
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

    public function calcularTotales(){

        $this->totalCompra=0;
        $this->totalIva=0;
        $this->totalDescuento=0;
        $this->totalItems=0;
        $this->totalCantidad=0;

        foreach ($this->detalleVenta as $key => $value) {
            $this->totalCompra += $value['total'];
            $this->totalIva += $value['iva'];
            $this->totalDescuento += $value['descuento'];
            $this->totalItems++;
            $this->totalCantidad += $value['cantidad'];
        }
    }

    public function deleteDetalle($codigo){

        foreach ($this->detalleVenta as $key => $value) {
            if($value['codigo'] == $codigo){
                unset($this->detalleVenta[$key]);
            }
        }

        $this->calcularTotales();
    }

    public function editarDetalle($codigo){



        $this->emit('loading');

        foreach ($this->detalleVenta as $key => $value) {
            if($value['codigo'] == $codigo){
                $this->editarDetalleActive = true;
                $this->nombreAgrega = $this->detalleVenta[$key]['nombre'];
                $this->cantidadAgrega = $this->detalleVenta[$key]['cantidad'];
                $this->idProductoSucursal = $this->detalleVenta[$key]['idProductoSucursal'];
                $this->stockAgrega = $this->detalleVenta[$key]['stock'];
                $this->costoAgrega = $this->detalleVenta[$key]['costo'];
                $this->tieneIvaAgrega = $this->detalleVenta[$key]['tiene_iva'];
                $this->productDetalle= ProductosModel::where('codigo', $codigo)->first();
                $this->openModal();
                $this->emit('doneLoading');
            }
        }
        $this->emit('doneLoading');
}


public function guardar(){

    $this->emit('loading');

    if(count($this->detalleVenta) == 0){
        session()->flash('messageError','Debe agregar al menos un producto');
        $this->emit('doneLoading');
        return;
    }

    if($this->clientes_id == null){
        session()->flash('messageError','Debe seleccionar un cliente');
        $this->emit('doneLoading');
        return;
    }

    if($this->pagos_id == null){
        session()->flash('messageError','Debe seleccionar un tipo de pago');
        $this->emit('doneLoading');
        return;
    }

    if($this->tipo_venta_id == null){
        session()->flash('messageError','Debe seleccionar un tipo de venta');
        $this->emit('doneLoading');
        return;
    }

    if($this->sucursales_id == null){
        session()->flash('messageError','Debe seleccionar una sucursal');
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

    $empresa=EmpresaModel::first();
    $sucrsal= SucursalesModel::where('id', $this->sucursales_id)->first();

    $factura = explode('-', $this->factura);
    $claveacceso='';

    if($this->tipo_venta_id == 2){
        //explode de la factura


        $this->factura = '100-100-'.$sucrsal->nota_venta;
    }else{

        $timestamp = strtotime($this->fecha);
        $new_date = date("d-m-Y", $timestamp);
        $claveacceso = Utils::claveAcceso(array(
            'fechaEmision'=>(string)$new_date,
            'codDoc'=>'01',
            'ruc'=>$empresa->ruc,
            'ambiente'=>(int)$empresa->ambiente,
            'estab'=>$sucrsal->establecimiento,
            'ptoEmi'=>$sucrsal->punto_emision,
            'secuencial'=>$factura[2]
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
    if($this->tipo_venta_id == 2){
        $sucrsal->nota_venta = $sucrsal->nota_venta + 1;
        $sucrsal->save();
    }else{
        $sucrsal->secuencial = $sucrsal->secuencial + 1;
        $sucrsal->save();
    }


    //guardar detalle
    foreach ($this->detalleVenta as $key => $value) {
        $detalle = new VentasDetalleModel();
        $detalle->ventas_id= $venta->id;
        $detalle->producto_sucursal_id= $value['idProductoSucursal'];
        $detalle->cantidad= $value['cantidad'];
        $detalle->precio= $value['costo'];
        $detalle->tiene_iva= $value['tiene_iva'];
        $detalle->iva= $value['iva'];
        $detalle->total= $value['total'];
        $detalle->total_sin_impuestos= $value['total'] - $value['iva'];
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

    $this->emit('doneLoading');
    session()->flash('message','Compra guardada correctamente');

    $this->limpiarTodo();
}


public function limpiarTodo(){


    $this->emit('loading');

    $this->productDetalle = new ProductosModel();
    $this->productDetalle->catidad=1;
    $this->productDetalle->costo=0;
    $this->productDetalle->precio=0;
    $this->productDetalle->nombre='';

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
    $this->sucursales_id = '';
    $this->detalleVenta = [];
    $this->productDetalle = new ProductosModel();
    $this->productDetalle->catidad=1;
    $this->productDetalle->costo=0;
    $this->productDetalle->precio=0;
    $this->productDetalle->nombre='';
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

}
