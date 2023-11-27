<?php

namespace App\Http\Livewire;

use App\Models\AjustesModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ListaAjustes extends Component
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
            $query = AjustesModel::with('usuario', 'sucursal');


            // Aplicamos los filtros según los valores de las propiedades del componente.
            if ($this->fBusqueda) {
                $query->where(function ($subquery) {
                    $subquery->where('ajuste', 'like', '%' . $this->fBusqueda . '%')
                        //busqueda por proveedor
                        ->orWhereHas('sucursal', function ($query) {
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
            $ajustes = $query->paginate($this->paginate);

            // Pasamos los ajustes a la vista.
            return view('livewire.lista-ajustes', [
                'ajustes' => $ajustes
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
