<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\ProductosModel;
use App\Models\ProductoSucursalModel;
use App\Models\SucursalesModel;
use App\Models\AjustesModel;
use App\Models\AjustesDetalleModel;
use Illuminate\Support\Facades\Auth;

class NuevoAjuste extends Component
{

    public $ajuste, $fecha, $usuario_id, $sucursal_id, $nota, $estado;

    public $ajusteId;

    public $detalleCompra = [];

    //relaciones
    public   $proveedores, $sucursales, $clientes;

    //producto encontrado
    public $productDetalle;

    public $search = '';
    public $results = [];

    //modal agergar
    public $nombreAgrega,  $cantidadAgrega, $stockAgrega, $costoAgrega, $tieneIvaAgrega, $idAgrega, $codigoAgrega, $tipoAgrega;

    //totales
    public $totalCompra = 0, $totalIva = 0, $totalDescuento = 0, $totalItems = 0, $totalCantidad = 0;

    //editar detalle
    public $editarDetalleActive = false;

    //open modal
    public $isOpen = false;

    public function  mount()
    {
        date_default_timezone_set('America/Guayaquil');

        $this->ajuste = date('YmdHis') . '-' . rand(100, 999);

        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad = 1;
        $this->productDetalle->costo = 0;
        $this->productDetalle->precio = 0;
        $this->productDetalle->nombre = '';
        $this->tipoAgrega = 'Agregar';

        $this->fecha = date('Y-m-d');


        $this->sucursales = SucursalesModel::where('estado', 1)->get();


        if (isset($_GET['ajusteId'])) {
            $this->ajusteId = $_GET['ajusteId'];
            $this->cargarAjuste($this->ajusteId);
        }
    }

    public function cargarAjuste($id)
    {
        $ajuste = AjustesModel::find($id);

        $this->ajuste = $ajuste->ajuste;
        $this->fecha = $ajuste->fecha;
        $this->nota = $ajuste->nota;
        $this->sucursal_id = $ajuste->sucursal_id;

        foreach ($ajuste->detalle as $key => $value) {

            $producto = ProductosModel::find($value->producto_id);

            $stock = ProductoSucursalModel::where('productos_id', $producto->id)->where('sucursales_id', $this->sucursal_id)->first();

            $detalle = array(
                'nombre' => $producto->nombre,
                'codigo' => $producto->codigo,
                'costo' => $producto->costo,
                'descuento' => 0,
                'stock' =>  $stock->cantidad,
                'iva' => 0,
                'lote' => '',
                'fecha' => '',
                'cantidad' => $value->cantidad,
                'compras_id' => 0,
                'productos_id' => $producto->id,
                'total' => 0,
                'tiene_iva' => $producto->tiene_iva,
                'tipo' => $value->opcion
            );

            $this->detalleCompra[] = $detalle;
        }
    }


    public function render()
    {
        //varifica si esta logueado
        if (Auth::check()) {
            //optiene el usuario logueado
            $user = Auth::user();

            return view('livewire.nuevo-ajuste');
        } else {
            return redirect()->to('/login');
        }
    }

    public function updatedSearch($value)
    {
        //seleccione una sucursal
        if ($this->sucursal_id == '') {
            //mesage
            session()->flash('messageError', 'Debe seleccionar una sucursal');
            $this->search = '';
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
                $productoSucursal = ProductoSucursalModel::where('sucursales_id', $this->sucursal_id)
                    ->where('productos_id', $this->results[0]->id)
                    ->first();

                if (!$productoSucursal) {

                    //crear en sucursal con stock 0
                    $productoSucursal = new ProductoSucursalModel();
                    $productoSucursal->sucursales_id = $this->sucursal_id;
                    $productoSucursal->productos_id = $this->results[0]->id;
                    $productoSucursal->cantidad = 0;
                    $productoSucursal->costo = $this->results[0]->costo;
                    $productoSucursal->save();
                }

                $this->productDetalle = $this->results[0];

                $this->nombreAgrega = $this->productDetalle->nombre;
                $this->cantidadAgrega = 1;
                $this->idAgrega = $this->productDetalle->id;
                $this->stockAgrega = $productoSucursal->cantidad;
                $this->tipoAgrega = $productoSucursal->id;
                $this->costoAgrega = $this->productDetalle->precio;
                $this->tieneIvaAgrega = $this->productDetalle->tiene_iva;
                $this->codigoAgrega = $this->productDetalle->codigo;
                $this->tipoAgrega = 'Agregar';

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
        $this->emit('openModal');
    }

    public function closeModal()
    {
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

        if ($this->tipoAgrega == 'Quitar') {
            if ($this->cantidadAgrega > $this->stockAgrega) {
                session()->flash('messageError', 'La cantidad no puede ser mayor al stock');
                return;
            }
        }


        $base = number_format($this->costoAgrega * $this->cantidadAgrega, 2, '.', '');

        //descuento
        $descuento = 0;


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
            'productos_id' => $this->idAgrega,
            'total' => $total,
            'tiene_iva' => $this->tieneIvaAgrega,
            'tipo' => $this->tipoAgrega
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
                    $this->detalleCompra[$key]['tiene_iva'] = $this->tieneIvaAgrega;
                    $this->detalleCompra[$key]['total'] = $total;
                    $this->detalleCompra[$key]['descuento'] = $descuento;
                    $this->detalleCompra[$key]['iva'] = $iva;
                    $this->detalleCompra[$key]['tipo'] = $this->tipoAgrega;
                }
            }
            $this->editarDetalleActive = false;
        } else {
            //agregar al array
            $this->detalleCompra[] = $detalle;
        }


        $this->search = '';
        $this->closeModal();
        // $this->calcularTotales();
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
                $this->tipoAgrega = $this->detalleCompra[$key]['tipo'];
                $this->codigoAgrega = $this->detalleCompra[$key]['codigo'];

                $this->productDetalle = ProductosModel::where('codigo', $codigo)->first();
                $this->openModal();
                $this->emit('doneLoading');
            }
        }
        $this->emit('doneLoading');
    }

    public function deleteDetalle($codigo)
    {

        foreach ($this->detalleCompra as $key => $value) {
            if ($value['codigo'] == $codigo) {
                unset($this->detalleCompra[$key]);
            }
        }
    }

    public function guardar()
    {

        if (count($this->detalleCompra) == 0) {
            session()->flash('message', 'Debe agregar al menos un producto');
            return;
        }

        //la cantidad no puede ser mayor a la cantidad maxima
        foreach ($this->detalleCompra as $key => $value) {

            if ($value['tipo'] == 'Quitar') {
                if ($value['cantidad'] > $value['stock']) {
                    session()->flash('message', 'La cantidad no puede ser mayor al stock si es quitar');
                    return;
                }
            }
        }


        //validate
        $this->validate([
            'sucursal_id' => 'required',
            'fecha' => 'required'
        ]);

        //guardar el ajuste
        $ajuste = AjustesModel::create([
            'ajuste' => $this->ajuste,
            'fecha' => $this->fecha,
            'usuario_id' => Auth::user()->id,
            'sucursal_id' => $this->sucursal_id,
            'nota' => $this->nota,
            'estado' => 1,
        ]);


        //guardar el detalle
        foreach ($this->detalleCompra as $key => $value) {
            $ajuste->detalle()->create([
                'producto_id' => $value['productos_id'],
                'opcion' => $value['tipo'],
                'cantidad' => $value['cantidad']
            ]);
        }

        //actualizar el stock

        foreach ($this->detalleCompra as $key => $value) {

            $id = $value['productos_id'];
            $ps = ProductoSucursalModel::where('productos_id', $id)->where('sucursales_id', $this->sucursal_id)->first();
            $cantidad = $value['cantidad'];

            if ($value['tipo'] == 'Agregar') {
                $ps->cantidad = $ps->cantidad + $cantidad;
            } else {
                $ps->cantidad = $ps->cantidad - $cantidad;
            }

            $ps->save();
        }

        session()->flash('message', 'Ajuste creado correctamente.');
        $this->limpiarTodo();
    }

    public function limpiarTodo()
    {
        $this->ajuste = date('YmdHis') . '-' . rand(100, 999);
        $this->fecha = date('Y-m-d');
        $this->nota = '';
        $this->detalleCompra = [];
        $this->totalCompra = 0;
        $this->totalIva = 0;
        $this->totalDescuento = 0;
        $this->totalItems = 0;
        $this->totalCantidad = 0;
        $this->search = '';
        $this->results = [];
        $this->productDetalle = new ProductosModel();
        $this->productDetalle->catidad = 1;
        $this->productDetalle->costo = 0;
        $this->productDetalle->precio = 0;
        $this->productDetalle->nombre = '';
        $this->tipoAgrega = 'Agregar';
    }
}
