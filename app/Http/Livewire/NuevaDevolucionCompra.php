<?php

namespace App\Http\Livewire;

use App\Models\ProductosModel;
use App\Models\ProveedorModel;
use App\Models\SucursalesModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NuevaDevolucionCompra extends Component
{

    public $devolucion,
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
    public $nombreAgrega,  $cantidadAgrega, $stockAgrega, $costoAgrega, $tieneIvaAgrega;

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

        //si no esta seleccionado el proveedor y el almacen dar error
        if ($this->proveedor_id == null || $this->sucursal_id == null) {
            $this->search = '';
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
                ->take(5) // Limitar los resultados a 5
                ->get();



            //si solo hay un resultado
            if (count($this->results) == 1) {
                $this->productDetalle = $this->results[0];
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
            'descuento' => $descuento,
            'stock' => $this->stockAgrega,
            'iva' => $iva,
            'lote' => '',
            'fecha' => '',
            'cantidad' => $this->cantidadAgrega,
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
                $this->productDetalle = ProductosModel::where('codigo', $codigo)->first();
                $this->openModal();
                $this->emit('doneLoading');
            }
        }
        $this->emit('doneLoading');
    }
}
