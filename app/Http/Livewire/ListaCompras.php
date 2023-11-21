<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\ComprasModel;
use App\Models\ComprasDetalleModel;
use App\Models\ProductoSucursalModel;
use Illuminate\Support\Facades\Auth;

class ListaCompras extends Component
{

    public function mount()
    {
        $this->rFiltros();
    }

    public $url;
    //filtros
    public $fBusqueda, $fEstado;

    public $compraAnular;

    public $paginate = 10;

    public function render()
    {

        if (Auth::check()) {
            // Creamos la consulta base que incluye las relaciones necesarias.
            $query = ComprasModel::with('estadoCV', 'proveedor', 'sucursal', 'detalle');


            // Aplicamos los filtros según los valores de las propiedades del componente.
            if ($this->fBusqueda) {
                $query->where(function ($subquery) {
                    $subquery->where('documento', 'like', '%' . $this->fBusqueda . '%')
                        //busqueda por proveedor
                        ->orWhereHas('proveedor', function ($query) {
                            $query->where('nombre', 'like', '%' . $this->fBusqueda . '%')
                                ->orWhere('documento', 'like', '%' . $this->fBusqueda . '%');
                        })->orWhereHas('sucursal', function ($query) {
                            $query->where('local', 'like', '%' . $this->fBusqueda . '%');
                        })->orWhereHas('estadoCV', function ($query) {
                            $query->where('estado', 'like', '%' . $this->fBusqueda . '%')
                                ->where('tipo', '=', 'COMPRA');
                        });
                });
            }

            if ($this->fEstado !== '') {
                $query->where('estado', $this->fEstado);
            }

            $query->orderBy('id', 'desc');

            // Paginamos el resultado de la consulta.
            $compras = $query->paginate($this->paginate);

            // Pasamos los compras a la vista.
            return view('livewire.lista-compras', [
                'compras' => $compras
            ]);
        } else {
            // Redirigimos al usuario a la página de inicio de sesión si no está autenticado.
            return redirect()->to('/login');
        }
    }

    public function rFiltros()
    {
        $this->fBusqueda = "";
        $this->fEstado = "";
    }

    public function anular($id)
    {
        $this->compraAnular = $id;
        $this->openModal();
    }

    public function openModal()
    {
        $this->emit('openModal');
    }
    public function closeModal()
    {
        $this->compraAnular = 0;
        $this->emit('closeModal');
    }

    public function confirmaAnula()
    {

        $compra = ComprasModel::where('id', $this->compraAnular)->first();
        $detalle = ComprasDetalleModel::with('producto')->where('compras_id', $this->compraAnular)->get();




        $valida = true;
        //valida q haya stock suficiente
        foreach ($detalle as $key => $value) {
            $id = $value->producto->id;

            $ps = ProductoSucursalModel::where('productos_id', $id)->where('sucursales_id', $compra->sucursales_id)->first();

            if ($ps) {
                $stock = $ps->cantidad;
            } else {
                $stock = 0;
            }
            $cantidad = $value->cantidad;

            if ($stock < $cantidad) {
                $valida = false;
            }
        }

        if ($valida) {
            //anula la compra
            $compra->estados_cv_id = 2;
            $compra->save();

            //devuelve el stock
            foreach ($detalle as $key => $value) {


                $id = $value->producto->id;
                $ps = ProductoSucursalModel::where('productos_id', $id)->where('sucursales_id', $compra->sucursales_id)->first();
                if ($ps) {
                    $stock = $ps->cantidad;
                } else {
                    $stock = 0;
                }
                $cantidad = $value->cantidad;
                $ps->cantidad = $ps->cantidad - $cantidad;
                $ps->save();
            }
        }

        //mesaage
        if ($valida) {
            session()->flash('message', 'Compra anulada correctamente.');
            $this->closeModal();
        } else {
            session()->flash('messageError', 'No se puede anular la compra, no hay stock suficiente.');
        }
    }
}
