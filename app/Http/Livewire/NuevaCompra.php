<?php

namespace App\Http\Livewire;

use App\Models\EstadosCVModel;
use App\Models\ProveedorModel;
use App\Models\SucursalesModel;
use App\Models\ComprasModel;
use App\Models\ComprasDetalleModel;
use App\Models\ProductosModel;
use App\Models\ProductoSucursalModel;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use stdClass;
use Livewire\WithFileUploads;

class NuevaCompra extends Component
{
    use WithFileUploads;

    public  $referencia,
            $fecha ,
            $nota,
            $estados_cv_id,
            $proveedores_id,
            $total,
            $iva,
            $documento,
            $pagada,
            $recibida,
            $documento_adjunto,
            $documento_cargado,
            $sucursales_id;

    public $compraId;

    public $detalleCompra = [];

    //relaciones
    public  $estadosCV, $proveedores, $sucursales;

    //producto encontrado
    public $productDetalle;

    public $search = '';
    public $results = [];

    //modal agergar
   public $nombreAgrega,  $cantidadAgrega, $decuentoAgrega, $costoAgrega, $tieneIvaAgrega;

   //totales
    public $totalCompra = 0, $totalIva = 0, $totalDescuento = 0, $totalItems=0, $totalCantidad=0;

    //editar detalle
    public $editarDetalleActive = false;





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
                $this->productDetalle = $this->results[0];
                $this->nombreAgrega = $this->productDetalle->nombre;
                $this->cantidadAgrega = 1;
                $this->decuentoAgrega = 0;
                $this->costoAgrega = $this->productDetalle->costo;
                $this->tieneIvaAgrega = $this->productDetalle->tiene_iva;

                $ban=false;

                //buscar si existe en el detalle
                foreach ($this->detalleCompra as $key => $value) {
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
        } else {
            $this->results = [];
        }
    }


    public function  mount(){

        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad=1;
        $this->productDetalle->costo=0;
        $this->productDetalle->precio=0;
        $this->productDetalle->nombre='';

        $this->fecha = date('Y-m-d');

        $this->estadosCV = EstadosCVModel::where('tipo', 'COMPRA')->get();
        $this->proveedores = ProveedorModel::where('estado', 1)->get();
        $this->sucursales = SucursalesModel::where('estado', 1)->get();

        if(isset($_GET['compraId'])){
            $this->compraId = $_GET['compraId'];
            $this->cargarCompra($this->compraId);
        }

    }


    public function cargarCompra($id){

        $this->emit('loading');

        $compra = ComprasModel::where('id', $id)->first();

        if(!$compra){
            $this->emit('doneLoading');
            session()->flash('message','La compra no existe');

        }

        $this->referencia = $compra->referencia;

        $fecha= explode(' ', $compra->fecha);

        $this->fecha = $fecha[0];

        $this->nota = $compra->nota;
        $this->estados_cv_id = $compra->estados_cv_id ? $compra->estados_cv_id : 1 ;
        $this->proveedores_id = $compra->proveedores_id;
        $this->total = $compra->total;
        $this->iva = $compra->iva;
        $this->documento = $compra->documento;
        $this->pagada = $compra->pagada;
        $this->recibida = $compra->recibida;
        $this->documento_adjunto = $compra->documento_adjunto;
        $this->sucursales_id = $compra->sucursales_id;

        $detalle= ComprasDetalleModel::with('producto')->where('compras_id', $id)->get();

        //llenar detalle

        foreach ($detalle as $key => $value) {
            $detalle=array(
                'nombre' => $value->producto->nombre,
                'codigo' => $value->producto->codigo,
                'costo' => $value->costo,
                'descuento' => $value->descuento,
                'iva' => $value->iva,
                'lote' => $value->lote,
                'fecha' => $value->fecha,
                'cantidad' => $value->cantidad,
                'compras_id' => $value->compras_id,
                'productos_id' => $value->productos_id,
                'total' => $value->total,
                'tiene_iva' => $value->tiene_iva
            );

            $this->detalleCompra[] = $detalle;
        }

        $this->emit('doneLoading');

        $this->calcularTotales();

    }


    public function openModal()
    {
        // $this->emit('table');
        $this->emit('openModal');


    }

    public function closeModal()
    {
        // $this->emit('table');
        $this->emit('closeModal');


    }

    public function render()
    {
          //varifica si esta logueado
          if(Auth::check()){
              //optiene el usuario logueado
              $user = Auth::user();

              return view('livewire.nueva-compra');

          }else{
              return redirect()->to('/login');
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

        $base= number_format($this->costoAgrega * $this->cantidadAgrega, 2, '.', '');

         //descuento
         $descuento = number_format( $this->decuentoAgrega * $this->cantidadAgrega, 2, '.', '');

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
            'descuento' => $descuento,
            'iva' => $iva,
            'lote' => '',
            'fecha' => '',
            'cantidad' => $this->cantidadAgrega,
            'compras_id' => 0,
            'productos_id' => $this->productDetalle->id,
            'total' => $total,
            'tiene_iva' => $this->tieneIvaAgrega
        );

        if($this->editarDetalleActive == true){

            foreach ($this->detalleCompra as $key => $value) {

                if($value['codigo'] == $this->productDetalle->codigo){
                    //reemplazar de un objeto
                    $this->detalleCompra[$key]['nombre'] = $this->nombreAgrega;
                    $this->detalleCompra[$key]['costo'] = $this->costoAgrega;
                    $this->detalleCompra[$key]['cantidad'] = $this->cantidadAgrega;
                    $this->detalleCompra[$key]['tiene_iva'] = $this->tieneIvaAgrega;
                    $this->detalleCompra[$key]['total'] = $total;
                    $this->detalleCompra[$key]['descuento'] = $descuento;
                    $this->detalleCompra[$key]['iva'] = $iva;
                }
            }
            $this->editarDetalleActive = false;
        }else{
            //agregar al array
            $this->detalleCompra[] = $detalle;
        }


        $this->search = '';
        $this->closeModal();
        $this->calcularTotales();

    }

    public function editCantidad( $cantidad,$codigo){


        if($cantidad <= 0){
            $cantidad = 1;
        }

            foreach ($this->detalleCompra as $key => $value) {
                if($value['codigo'] == $codigo){
                    //reemplazar de un objeto
                    $this->detalleCompra[$key]['cantidad'] = $cantidad;
                    //iva
                    $iva = 0;
                    $total=0;

                    $base= number_format($this->detalleCompra[$key]['costo'] * $this->detalleCompra[$key]['cantidad'], 2, '.', '');

                    //descuento
                    $descuento = number_format( $this->detalleCompra[$key]['descuento'] * $this->detalleCompra[$key]['cantidad'], 2, '.', '');

                    if($descuento > $base){
                        session()->flash('messageError','El descuento no puede ser mayor al costo');
                        return;
                    }

                    //descuento
                    $base = $base - $descuento;

                    if($this->detalleCompra[$key]['tiene_iva'] == 1){
                        $iva = number_format($base * 0.12, 2, '.', '');
                    }
                    //total
                    $total = $base + $iva;
                    $this->detalleCompra[$key]['total'] = $total;
                    $this->detalleCompra[$key]['iva'] = $iva;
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

        foreach ($this->detalleCompra as $key => $value) {
            $this->totalCompra += $value['total'];
            $this->totalIva += $value['iva'];
            $this->totalDescuento += $value['descuento'];
            $this->totalItems++;
            $this->totalCantidad += $value['cantidad'];
        }
    }

    public function deleteDetalle($codigo){

        foreach ($this->detalleCompra as $key => $value) {
            if($value['codigo'] == $codigo){
                unset($this->detalleCompra[$key]);
            }
        }

        $this->calcularTotales();
    }

    public function editarDetalle($codigo){



            $this->emit('loading');

            foreach ($this->detalleCompra as $key => $value) {
                if($value['codigo'] == $codigo){
                    $this->editarDetalleActive = true;
                    $this->nombreAgrega = $this->detalleCompra[$key]['nombre'];
                    $this->cantidadAgrega = $this->detalleCompra[$key]['cantidad'];
                    $this->decuentoAgrega = number_format( $this->detalleCompra[$key]['descuento'] / $this->detalleCompra[$key]['cantidad'], 2, '.', '');
                    $this->costoAgrega = $this->detalleCompra[$key]['costo'];
                    $this->tieneIvaAgrega = $this->detalleCompra[$key]['tiene_iva'];
                    $this->productDetalle= ProductosModel::where('codigo', $codigo)->first();
                    $this->openModal();
                    $this->emit('doneLoading');
                }
            }
            $this->emit('doneLoading');
    }

    public function guardar(){


        if(count($this->detalleCompra) == 0){
            session()->flash('message','Debe agregar al menos un producto');
            return;
        }

        //validate
        $this->validate([
            'fecha' => 'required',
            'proveedores_id' => 'required',
            'documento' => 'required',
            'pagada' => 'required',
            'recibida' => 'required',
            'sucursales_id' => 'required',
        ]);


        $this->emit('loading');

        if($this->documento_cargado){
            $this->documento_cargado->store('compras', 'public');
            $this->documento_adjunto = $this->documento_cargado->hashName();
        }else{
            $this->documento_adjunto = '';
        }

        //guardar

        //agregar hora a la fecha
        $this->fecha = $this->fecha.' '.date('H:i:s');


        $compra = ComprasModel::create([
            'referencia' => $this->referencia? $this->referencia : '',
            'fecha' => $this->fecha,
            'estados_cv_id' => $this->estados_cv_id ? $this->estados_cv_id : 1,
            'proveedores_id' => $this->proveedores_id,
            'total' => $this->totalCompra,
            'iva' => $this->totalIva,
            'documento' => $this->documento,
            'pagada' => $this->pagada,
            'recibida' => $this->recibida,
            'descuento' => $this->totalDescuento? $this->totalDescuento : 0,
            'documento_adjunto' => $this->documento_adjunto? $this->documento_adjunto : '',
            'sucursales_id' => $this->sucursales_id,
            'nota' => $this->nota? $this->nota : '',
        ]);

        foreach ($this->detalleCompra as $key => $value) {
            $detalle = ComprasDetalleModel::create([
                'costo' => $value['costo'],
                'descuento' => $value['descuento'],
                'iva' => $value['iva'],
                'lote' => $value['lote'],
                'cantidad' => $value['cantidad'],
                'compras_id' => $compra->id,
                'productos_id' => $value['productos_id'],
                'total' => $value['total'],
                'tiene_iva' => $value['tiene_iva']
            ]);
        }

        //actualizar numero de compra
        $sucrsal= SucursalesModel::where('id', $this->sucursales_id)->first();
        $sucrsal->compra = $sucrsal->compra + 1;
        $sucrsal->save();

        //aumentar stock en la sucursal
        foreach ($this->detalleCompra as $key => $value) {
            $productoSucursal = ProductoSucursalModel::where('productos_id', $value['productos_id'])
                                                        ->where('sucursales_id', $this->sucursales_id)
                                                        ->first();
            if($productoSucursal){
                $productoSucursal->cantidad = $productoSucursal->cantidad + $value['cantidad'];
                $productoSucursal->save();
            }else{
                $productoSucursal = ProductoSucursalModel::create([
                    'productos_id' => $value['productos_id'],
                    'cantidad' => $value['cantidad'],
                    'sucursales_id' => $this->sucursales_id,
                    'costo' => $value['costo']
                ]);
            }
        }

        $this->emit('doneLoading');
        session()->flash('message','Compra guardada correctamente');
        $this->limpiarTodo();

    }

    //update sucrusal_id
    public function updatedSucursalesId($value)
    {
        $this->emit('loading');


        $this->sucursales_id = $value;

        if($this->compraId == null){
            $sucrsal= SucursalesModel::where('id', $this->sucursales_id)->first();
            //agregar 0 a la izquierda
            $sucrsal->compra = str_pad($sucrsal->compra, 9, "0", STR_PAD_LEFT);

            $this->documento = $sucrsal->establecimiento.'-'.$sucrsal->punto_emision.'-'.$sucrsal->compra;

        }
        $this->emit('doneLoading');
    }

    //limpiar todo
    public function limpiarTodo(){

        $this->emit('loading');

        $this->referencia = '';
        $this->fecha = date('Y-m-d');
        $this->nota = '';
        $this->estados_cv_id = 1;
        $this->proveedores_id = '';
        $this->total = 0;
        $this->iva = 0;
        $this->documento = '';
        $this->pagada = '';
        $this->recibida = '';
        $this->documento_adjunto = '';
        $this->documento_cargado = '';
        $this->sucursales_id = '';
        $this->detalleCompra = [];
        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad=1;
        $this->productDetalle->costo=0;
        $this->productDetalle->precio=0;
        $this->productDetalle->nombre='';
        $this->search = '';
        $this->results = [];
        $this->nombreAgrega = '';
        $this->cantidadAgrega = 1;
        $this->decuentoAgrega = 0;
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
