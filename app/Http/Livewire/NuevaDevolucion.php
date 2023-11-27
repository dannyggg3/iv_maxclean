<?php

namespace App\Http\Livewire;

use App\Models\ClientesModel;
use App\Models\DevolucionDetalleModel;
use App\Models\DevolucionModel;
use App\Models\ProductosModel;
use App\Models\ProductoSucursalModel;
use App\Models\ProveedorModel;
use App\Models\SucursalesModel;
use App\Models\VentasDetalleModel;
use App\Models\VentasModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NuevaDevolucion extends Component
{

    public $devolucion, $cliente_id, $venta_id, $sucursal_id, $usuario_id, $items, $iva, $subtotal0, $subtotal12, $total, $nota, $fecha, $estado, $referencia;

    public $devolucionId;

    public $detalleCompra = [];

    //relaciones
    public   $proveedores, $sucursales, $clientes;

    //producto encontrado
    public $productDetalle;

    public $search = '';
    public $results = [];

    //modal agergar
    public $nombreAgrega,  $cantidadAgrega, $stockAgrega, $costoAgrega, $tieneIvaAgrega, $idAgrega, $codigoAgrega, $cantidadMaximaAgrega;

    //totales
    public $totalCompra = 0, $totalIva = 0, $totalDescuento = 0, $totalItems = 0, $totalCantidad = 0;

    //editar detalle
    public $editarDetalleActive = false;

    //open modal
    public $isOpen = false;




    public function  mount()
    {
        date_default_timezone_set('America/Guayaquil');

        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad = 1;
        $this->productDetalle->costo = 0;
        $this->productDetalle->precio = 0;
        $this->productDetalle->nombre = '';

        $this->fecha = date('Y-m-d');

        $this->proveedores = ProveedorModel::where('estado', 1)->get();
        $this->sucursales = SucursalesModel::where('estado', 1)->get();
        $this->clientes = ClientesModel::where('estado', 1)->get();

        if (isset($_GET['devolucionId'])) {
            $this->devolucionId = $_GET['devolucionId'];
            $this->cargarCompra($this->devolucionId);
        }
    }

    public function cargarCompra($id)
    {
        $devolucion = DevolucionModel::with('sucursal', 'cliente', 'detalle')
            ->where('id', $id)
            ->first();

        $this->devolucion = $devolucion->devolucion;
        $this->sucursal_id = $devolucion->sucursal->id;
        $this->cliente_id = $devolucion->cliente->id;
        $this->venta_id = $devolucion->venta_id;
        $fecha = explode(' ', $devolucion->fecha);
        $this->fecha = $fecha[0];
        $this->nota = $devolucion->nota;
        $this->referencia = $devolucion->venta->factura;

        $devDetalle = DevolucionDetalleModel::with('producto')->where('devolucion_id', $id)->get();


        foreach ($devDetalle as $key => $value) {

            $detalle = array(
                'nombre' => $value->producto->nombre,
                'codigo' => $value->producto->codigo,
                'costo' => $value->precio,
                'descuento' => $value->descuento,
                'stock' => $value->stock,
                'iva' => $value->iva,
                'lote' => '',
                'fecha' => '',
                'cantidad' => $value->cantidad,
                'cantidad_maxima' => $value->cantidad,
                'compras_id' => 0,
                'productos_id' => $value->producto_id,
                'total' => $value->total,
                'tiene_iva' => $value->tiene_iva
            );

            $this->detalleCompra[] = $detalle;
        }

        $this->calcularTotales();
    }


    public function render()
    {
        //varifica si esta logueado
        if (Auth::check()) {
            //optiene el usuario logueado
            $user = Auth::user();

            return view('livewire.nueva-devolucion');
        } else {
            return redirect()->to('/login');
        }
    }

    //update referencia
    public function updatedReferencia($value)
    {
        if (strlen($value) >= 17) {
            $venta = VentasModel::with('sucursal', 'cliente', 'detalle')
                ->where('factura', $value)
                //que no exita el idVenta en devolucion
                ->whereNotIn('id', function ($query) {
                    $query->select('venta_id')
                        ->from('devoluciones');
                })
                ->first();
            if ($venta) {

                $detalle = VentasDetalleModel::join('producto_sucursal', 'producto_sucursal.id', '=', 'detalle_venta.producto_sucursal_id')
                    ->join('productos', 'productos.id', '=', 'producto_sucursal.productos_id')
                    ->where('detalle_venta.ventas_id', $venta->id)
                    ->select('detalle_venta.*', 'productos.nombre', 'productos.codigo', 'productos.id as producto_id', 'producto_sucursal.cantidad as stock')
                    ->get();


                $this->venta_id = $venta->id;
                $this->sucursal_id = $venta->sucursal->id;
                $this->cliente_id = $venta->cliente->id;

                foreach ($detalle as $key => $value) {

                    $detalle = array(
                        'nombre' => $value->nombre,
                        'codigo' => $value->codigo,
                        'costo' => $value->precio,
                        'descuento' => $value->descuento,
                        'stock' => $value->stock,
                        'iva' => $value->iva,
                        'lote' => '',
                        'fecha' => '',
                        'cantidad' => $value->cantidad,
                        'cantidad_maxima' => $value->cantidad,
                        'compras_id' => 0,
                        'productos_id' => $value->producto_id,
                        'total' => $value->total,
                        'tiene_iva' => $value->tiene_iva
                    );

                    $this->detalleCompra[] = $detalle;
                }

                $this->cargarNumeroDevolucion();

                $this->calcularTotales();
            } else {
                session()->flash('messageError', 'No se encontro la venta o ya fue devuelta');
            }
        } else {
            $this->venta_id = '';
            $this->sucursal_id = '';
            $this->cliente_id = '';
            $this->detalleCompra = [];
            $this->calcularTotales();
        }
    }

    public function calcularTotales()
    {

        $this->totalCompra = 0;
        $this->totalIva = 0;
        $this->totalDescuento = 0;
        $this->totalItems = 0;
        $this->totalCantidad = 0;

        foreach ($this->detalleCompra as $key => $value) {
            $this->totalCompra += $value['total'];
            $this->totalIva += $value['iva'];
            $this->totalDescuento += $value['descuento'];
            $this->totalItems++;
            $this->totalCantidad += $value['cantidad'];
        }
    }

    public function editarDetalle($codigo)
    {
        $this->emit('loading');

        foreach ($this->detalleCompra as $key => $value) {
            if ($value['codigo'] == $codigo) {
                $this->editarDetalleActive = true;
                $this->nombreAgrega = $this->detalleCompra[$key]['nombre'];
                $this->cantidadAgrega = $this->detalleCompra[$key]['cantidad'];
                $this->stockAgrega = $this->detalleCompra[$key]['stock'];
                $this->costoAgrega = $this->detalleCompra[$key]['costo'];
                $this->tieneIvaAgrega = $this->detalleCompra[$key]['tiene_iva'];
                $this->idAgrega = $this->detalleCompra[$key]['productos_id'];
                $this->cantidadMaximaAgrega = $this->detalleCompra[$key]['cantidad_maxima'];
                $this->codigoAgrega = $this->detalleCompra[$key]['codigo'];

                $this->productDetalle = ProductosModel::where('codigo', $codigo)->first();
                $this->openModal();
                $this->emit('doneLoading');
            }
        }
        $this->emit('doneLoading');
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

        if ($this->cantidadAgrega > $this->cantidadMaximaAgrega) {
            session()->flash('messageError', 'La cantidad no puede ser mayor a la cantidad maxima');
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
            'descuento' => $descuento,
            'iva' => $iva,
            'lote' => '',
            'fecha' => '',
            'cantidad' => $this->cantidadAgrega,
            'cantidad_maxima' => $this->cantidadMaximaAgrega,
            'compras_id' => 0,
            'productos_id' => $this->productDetalle->id,
            'total' => $total,
            'tiene_iva' => $this->tieneIvaAgrega
        );

        if ($this->editarDetalleActive == true) {

            foreach ($this->detalleCompra as $key => $value) {

                if ($value['codigo'] == $this->productDetalle->codigo) {
                    //reemplazar de un objeto
                    $this->detalleCompra[$key]['nombre'] = $this->nombreAgrega;
                    $this->detalleCompra[$key]['costo'] = $this->costoAgrega;
                    $this->detalleCompra[$key]['cantidad'] = $this->cantidadAgrega;
                    $this->detalleCompra[$key]['stock'] = $this->stockAgrega;
                    $this->detalleCompra[$key]['productos_id'] = $this->idAgrega;
                    $this->detalleCompra[$key]['codigo'] = $this->codigoAgrega;
                    $this->detalleCompra[$key]['cantidad_maxima'] = $this->cantidadMaximaAgrega;
                    $this->detalleCompra[$key]['tiene_iva'] = $this->tieneIvaAgrega;
                    $this->detalleCompra[$key]['total'] = $total;
                    $this->detalleCompra[$key]['descuento'] = $descuento;
                    $this->detalleCompra[$key]['iva'] = $iva;
                }
            }
            $this->editarDetalleActive = false;
        } else {
            //agregar al array
            $this->detalleCompra[] = $detalle;
        }


        $this->search = '';
        $this->closeModal();
        $this->calcularTotales();
    }



    public function cargarNumeroDevolucion()
    {

        $sucrsal = SucursalesModel::where('id', $this->sucursal_id)->first();
        //agregar 0 a la izquierda
        $sucrsal->devolucion = str_pad($sucrsal->devolucion, 9, "0", STR_PAD_LEFT);

        $this->devolucion = $sucrsal->establecimiento . '-' . $sucrsal->punto_emision . '-' . $sucrsal->devolucion;
    }

    public function openModal()
    {
        // $this->emit('table');
        $this->isOpen = true;
        $this->emit('openModal');
    }

    public function closeModal()
    {
        // $this->emit('table');
        $this->isOpen = false;
        $this->emit('closeModal');
    }

    public function guardar()
    {

        if (count($this->detalleCompra) == 0) {
            session()->flash('message', 'Debe agregar al menos un producto');
            return;
        }

        //la cantidad no puede ser mayor a la cantidad maxima
        foreach ($this->detalleCompra as $key => $value) {
            if ($value['cantidad'] > $value['cantidad_maxima']) {
                session()->flash('message', 'La cantidad no puede ser mayor a la cantidad maxima');
                return;
            }
        }

        //validate
        $this->validate([
            'cliente_id' => 'required',
            'sucursal_id' => 'required',
            'fecha' => 'required',
            'referencia' => 'required'
        ]);

        //guardar la devolucion
        $devolucion = DevolucionModel::create([
            'devolucion' => $this->devolucion,
            'cliente_id' => $this->cliente_id,
            'venta_id' => $this->venta_id,
            'sucursal_id' => $this->sucursal_id,
            'usuario_id' => Auth::user()->id,
            'items' => $this->totalItems,
            'iva' => $this->totalIva,
            'subtotal0' => 0,
            'subtotal12' => $this->totalCompra,
            'total' => $this->totalCompra,
            'nota' => $this->nota,
            'fecha' => $this->fecha,
            'estado' => 1
        ]);



        //guardar el detalle
        foreach ($this->detalleCompra as $key => $value) {
            $devolucion->detalle()->create([
                'producto_id' => $value['productos_id'],
                'cantidad' => $value['cantidad'],
                'precio' => $value['costo'],
                'iva' => $value['iva'],
                'subtotal0' => 0,
                'subtotal12' => $value['total'] - $value['iva'],
                'total' => $value['total']
            ]);
        }

        //actualizar el stock
        foreach ($this->detalleCompra as $key => $value) {

            $id = $value['productos_id'];
            $ps = ProductoSucursalModel::where('productos_id', $id)->where('sucursales_id', $this->sucursal_id)->first();
            $cantidad = $value['cantidad'];
            $ps->cantidad = $ps->cantidad + $cantidad;
            $ps->save();
        }

        //actualizar el numero de devolucion
        $sucrsal = SucursalesModel::where('id', $this->sucursal_id)->first();
        $sucrsal->devolucion = $sucrsal->devolucion + 1;
        $sucrsal->save();



        session()->flash('message', 'Devolucion de venta creada correctamente.');
        $this->limpiarTodo();
    }

    public function limpiarTodo()
    {

        $this->devolucion = '';
        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad = 1;
        $this->productDetalle->costo = 0;
        $this->productDetalle->precio = 0;
        $this->productDetalle->nombre = '';

        $this->fecha = date('Y-m-d');

        $this->proveedores = ProveedorModel::where('estado', 1)->get();
        $this->sucursales = SucursalesModel::where('estado', 1)->get();
        $this->clientes = ClientesModel::where('estado', 1)->get();

        $this->detalleCompra = [];
        $this->totalCompra = 0;
        $this->totalIva = 0;
        $this->totalDescuento = 0;
        $this->totalItems = 0;
        $this->totalCantidad = 0;
        $this->referencia = '';

        $this->cliente_id = '';
        $this->venta_id = '';
        $this->sucursal_id = '';
        $this->usuario_id = '';
        $this->items = '';
        $this->iva = '';
        $this->subtotal0 = '';
        $this->subtotal12 = '';
        $this->total = '';
        $this->nota = '';
        $this->estado = '';
        $this->referencia = '';
    }

    public function deleteDetalle($codigo)
    {

        foreach ($this->detalleCompra as $key => $value) {
            if ($value['codigo'] == $codigo) {
                unset($this->detalleCompra[$key]);
            }
        }

        $this->calcularTotales();
    }
}
