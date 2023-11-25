<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\DevolucionCompraModel;
use App\Models\DevolucionCompraDetalleModel;
use App\Models\ProductoSucursalModel;
use Illuminate\Support\Facades\Auth;


class ListaDevolucionCompra extends Component
{

    public $url;
    //filtros
    public $fBusqueda, $fEstado;

    public $compraAnular;

    public $paginate = 10;

    public function mount()
    {
        $this->rFiltros();
    }

    public function render()
    {
        if (Auth::check()) {
            // Creamos la consulta base que incluye las relaciones necesarias.
            $query = DevolucionCompraModel::with('proveedor', 'sucursal', 'usuario', 'detalle');


            // Aplicamos los filtros según los valores de las propiedades del componente.
            if ($this->fBusqueda) {
                $query->where(function ($subquery) {
                    $subquery->where('devolucion', 'like', '%' . $this->fBusqueda . '%')
                        //busqueda por proveedor
                        ->orWhereHas('proveedor', function ($query) {
                            $query->where('nombre', 'like', '%' . $this->fBusqueda . '%')
                                ->orWhere('documento', 'like', '%' . $this->fBusqueda . '%');
                        })->orWhereHas('sucursal', function ($query) {
                            $query->where('local', 'like', '%' . $this->fBusqueda . '%');
                        })->orWhereHas('usuario', function ($query) {
                            $query->where('name', 'like', '%' . $this->fBusqueda . '%')
                                ->where('email', 'like', '%' . $this->fBusqueda . '%');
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
            return view('livewire.lista-devolucion-compra', [
                'devolucionCompras' => $compras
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
}
