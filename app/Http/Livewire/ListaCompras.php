<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\ComprasModel;
use App\Models\ComprasDetalleModel;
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

    public $paginate = 10;

    public function render()
    {

        if (Auth::check()) {
            // Creamos la consulta base que incluye las relaciones necesarias.
            $query = ComprasModel::with('estadoCV','proveedor','sucursal','detalle');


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
        $this->fBusqueda="";
        $this->fEstado="";
    }

}
