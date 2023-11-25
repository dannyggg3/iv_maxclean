<?php

namespace App\Http\Livewire;

use App\Models\DevolucionCompraModel;
use App\Models\ProductosModel;
use App\Models\ProductoSucursalModel;
use App\Models\ProveedorModel;
use App\Models\SucursalesModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class NuevaDevolucionCompra extends Component
{

    public
        $devolucion,
        $proveedor_id,
        $sucursal_id,
        $usuario_id,
        $items,
        $iva,
        $subtotal0,
        $subtotal12,
        $total,
        $nota,
        $fecha,
        $estado,
        $referencia;


    public $devolucionCompraId;

    public $detalleCompra = [];

    //relaciones
    public   $proveedores, $sucursales;

    //producto encontrado
    public $productDetalle;

    public $search = '';
    public $results = [];

    //modal agergar
    public $nombreAgrega,  $cantidadAgrega, $stockAgrega, $costoAgrega, $tieneIvaAgrega, $idAgrega, $codigoAgrega;

    //totales
    public $totalCompra = 0, $totalIva = 0, $totalDescuento = 0, $totalItems = 0, $totalCantidad = 0;

    //editar detalle
    public $editarDetalleActive = false;

    //open modal
    public $isOpen = false;


    public function  mount()
    {

        date_default_timezone_set('America/Guayaquil');

        $this->devolucion = date('YmdHis') . '-' . rand(100, 999);
        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad = 1;
        $this->productDetalle->costo = 0;
        $this->productDetalle->precio = 0;
        $this->productDetalle->nombre = '';



        $this->fecha = date('Y-m-d');


        $this->proveedores = ProveedorModel::where('estado', 1)->get();
        $this->sucursales = SucursalesModel::where('estado', 1)->get();

        if (isset($_GET['devolucionCompraId'])) {
            $this->devolucionCompraId = $_GET['devolucionCompraId'];
            $this->cargarCompra($this->devolucionCompraId);
        }
    }

    public function cargarCompra($id)
    {

        $devolucionCompra = DevolucionCompraModel::with('detalle')->where('id', $id)->first();

        $this->devolucion = $devolucionCompra->devolucion;
        $this->proveedor_id = $devolucionCompra->proveedor_id;
        $this->sucursal_id = $devolucionCompra->sucursal_id;
        $this->usuario_id = $devolucionCompra->usuario_id;
        $this->items = $devolucionCompra->items;
        $this->iva = $devolucionCompra->iva;
        $this->subtotal0 = $devolucionCompra->subtotal0;
        $this->subtotal12 = $devolucionCompra->subtotal12;
        $this->total = $devolucionCompra->total;
        $this->nota = $devolucionCompra->nota;
        $fecha = explode(' ', $devolucionCompra->fecha);

        $this->fecha = $fecha[0];
        $this->estado = $devolucionCompra->estado;
        $this->referencia = $devolucionCompra->referencia;

        foreach ($devolucionCompra->detalle as $key => $value) {

            $detalle = array(
                'nombre' => $value->producto->nombre,
                'codigo' => $value->producto->codigo,
                'costo' => $value->precio,
                'descuento' => $value->descuento,
                'stock' => 0,
                'iva' => $value->iva,
                'lote' => '',
                'fecha' => '',
                'cantidad' => $value->cantidad,
                'compras_id' => 0,
                'productos_id' => $value->producto_id,
                'total' => $value->total,
                'tiene_iva' => $value->producto->tiene_iva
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

            return view('livewire.nueva-devolucion-compra');
        } else {
            return redirect()->to('/login');
        }
    }

    public function updatedSearch($value)
    {

        Log::info('updatedSearch' . $value);

        //si no esta seleccionado el proveedor y el almacen dar error
        if ($this->proveedor_id == null || $this->sucursal_id == null) {

            session()->flash('messageError', 'Debe seleccionar un proveedor y un almacen');
            return;
        }


        if (strlen($value) > 2) { // Considerar la búsqueda cuando hay más de 2 caracteres.
            //si existe el caracter "-" separar la busqueda
            if (strpos($value, '-') !== false) {
                $codigo = explode('-', $value);

                $this->search = $codigo[0];
                //limpiar espacios
                $this->search = trim($this->search);
            }



            $this->results = ProductosModel::join('producto_sucursal', 'productos.id', '=', 'producto_sucursal.productos_id')
                ->join('sucursales', 'producto_sucursal.sucursales_id', '=', 'sucursales.id')
                ->where('productos.estado', 1)
                ->where('productos.tipo_producto_id', 1)
                ->where('sucursales.id', $this->sucursal_id)
                ->where('productos.nombre', 'like', '%' . $this->search . '%')
                ->orWhere('productos.codigo', 'like', '%' . $this->search . '%')
                ->take(5);

            $this->results = $this->results->get();


            //si solo hay un resultado
            if (count($this->results) == 1) {



                $this->productDetalle = $this->results[0];
                $this->idAgrega = $this->productDetalle->productos_id;
                $this->codigoAgrega = $this->productDetalle->codigo;
                $this->nombreAgrega = $this->productDetalle->nombre;
                $this->cantidadAgrega = 1;
                $this->stockAgrega = $this->results[0]->cantidad;
                $this->costoAgrega = $this->productDetalle->costo;
                $this->tieneIvaAgrega = $this->productDetalle->tiene_iva;

                $ban = false;

                //buscar si existe en el detalle
                foreach ($this->detalleCompra as $key => $value) {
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

                $this->search = '';
            }
        } else {
            $this->results = [];
        }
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

    public function agregarDetalle()
    {
        //iva
        $iva = 0;
        $total = 0;



        if ($this->idAgrega == null || $this->idAgrega == '') {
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
            'codigo' => $this->codigoAgrega,
            'costo' => $this->costoAgrega,
            'descuento' => $descuento,
            'stock' => $this->stockAgrega,
            'iva' => $iva,
            'lote' => '',
            'fecha' => '',
            'cantidad' => $this->cantidadAgrega,
            'compras_id' => 0,
            'productos_id' => $this->idAgrega,
            'total' => $total,
            'tiene_iva' => $this->tieneIvaAgrega
        );

        if ($this->editarDetalleActive == true) {

            foreach ($this->detalleCompra as $key => $value) {

                if ($value['codigo'] == $this->productDetalle->codigo) {
                    //reemplazar de un objeto
                    $this->detalleCompra[$key]['nombre'] = $this->nombreAgrega;
                    $this->detalleCompra[$key]['codigo'] = $this->codigoAgrega;
                    $this->detalleCompra[$key]['productos_id'] = $this->idAgrega;
                    $this->detalleCompra[$key]['costo'] = $this->costoAgrega;
                    $this->detalleCompra[$key]['cantidad'] = $this->cantidadAgrega;
                    $this->detalleCompra[$key]['tiene_iva'] = $this->tieneIvaAgrega;
                    $this->detalleCompra[$key]['total'] = $total;
                    $this->detalleCompra[$key]['descuento'] = $descuento;
                    $this->detalleCompra[$key]['stock'] = $this->stockAgrega;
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

    public function editCantidad($cantidad, $codigo)
    {



        if ($cantidad <= 0) {
            $cantidad = 1;
        }

        foreach ($this->detalleCompra as $key => $value) {
            if ($value['codigo'] == $codigo) {

                if ($cantidad > $this->detalleCompra[$key]['stock']) {
                    session()->flash('messageError', 'La cantidad no puede ser mayor al stock');
                    //borrar
                    $this->deleteDetalle($this->detalleCompra[$key]['codigo']);
                    $this->emit('doneLoading');
                    return;
                }

                //reemplazar de un objeto
                $this->detalleCompra[$key]['cantidad'] = $cantidad;
                //iva
                $iva = 0;
                $total = 0;

                $base = number_format($this->detalleCompra[$key]['costo'] * $this->detalleCompra[$key]['cantidad'], 2, '.', '');

                //descuento
                $descuento = 0;

                if ($descuento > $base) {
                    session()->flash('messageError', 'El descuento no puede ser mayor al costo');
                    return;
                }

                //descuento
                $base = $base - $descuento;

                if ($this->detalleCompra[$key]['tiene_iva'] == 1) {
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

    public function deleteDetalle($codigo)
    {

        foreach ($this->detalleCompra as $key => $value) {
            if ($value['codigo'] == $codigo) {
                unset($this->detalleCompra[$key]);
            }
        }

        $this->calcularTotales();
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
                $this->codigoAgrega = $this->detalleCompra[$key]['codigo'];
                $this->productDetalle = ProductosModel::where('codigo', $codigo)->first();
                $this->openModal();
                $this->emit('doneLoading');
            }
        }
        $this->emit('doneLoading');
    }

    public function guardar()
    {

        if (count($this->detalleCompra) == 0) {
            session()->flash('message', 'Debe agregar al menos un producto');
            return;
        }

        //validate
        $this->validate([
            'proveedor_id' => 'required',
            'sucursal_id' => 'required',
            'fecha' => 'required'
        ]);

        //validar si hay stock suficiente



        foreach ($this->detalleCompra as $key => $value) {

            $id = $value['productos_id'];
            $ps = ProductoSucursalModel::where('productos_id', $id)->where('sucursales_id', $this->sucursal_id)->first();

            if ($ps) {
                $stock = $ps->cantidad;
            } else {
                $stock = 0;
            }
            $cantidad = $value['cantidad'];

            if ($stock < $cantidad) {
                session()->flash('messageError', 'No hay stock suficiente del producto ' . $value['nombre']);
                return;
            }
        }


        //guardar
        $decolucionCompra = DevolucionCompraModel::create([
            'devolucion' => $this->devolucion,
            'proveedor_id' => $this->proveedor_id,
            'sucursal_id' => $this->sucursal_id,
            'usuario_id' => Auth::user()->id,
            'items' => $this->totalItems,
            'iva' => $this->totalIva,
            'subtotal0' => 0,
            'subtotal12' => $this->totalCompra,
            'total' => $this->totalCompra,
            'nota' => $this->nota,
            'fecha' => $this->fecha,
            'estado' => 1,
            'referencia' => $this->referencia
        ]);

        //guardar el detalle
        foreach ($this->detalleCompra as $key => $value) {

            $decolucionCompra->detalle()->create([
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
            $ps->cantidad = $ps->cantidad - $cantidad;

            $ps->save();
        }

        session()->flash('message', 'Devolucion de compra creada correctamente.');
        $this->limpiarTodo();
    }

    public function limpiarTodo()
    {
        $this->devolucion = date('YmdHis') . '-' . rand(100, 999);
        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad = 1;
        $this->productDetalle->costo = 0;
        $this->productDetalle->precio = 0;
        $this->productDetalle->nombre = '';
        $this->fecha = date('Y-m-d');


        $this->proveedor_id = null;
        $this->sucursal_id = null;
        $this->usuario_id = null;
        $this->items = null;
        $this->iva = null;
        $this->subtotal0 = null;
        $this->subtotal12 = null;
        $this->total = null;
        $this->nota = null;
        $this->fecha = null;
        $this->estado = 1;
        $this->referencia = null;

        $this->search = '';
        $this->results = [];
        $this->nombreAgrega = '';
        $this->codigoAgrega = null;
        $this->idAgrega = null;
        $this->cantidadAgrega = 1;
        $this->stockAgrega = 0;
        $this->costoAgrega = 0;
        $this->tieneIvaAgrega = 0;
        $this->totalCompra = 0;
        $this->totalIva = 0;
        $this->totalDescuento = 0;
        $this->totalItems = 0;
        $this->totalCantidad = 0;
        $this->editarDetalleActive = false;
        $this->detalleCompra = [];

        $this->emit('doneLoading');
    }
}
