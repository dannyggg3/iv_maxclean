<?php

namespace App\Http\Livewire;


use Livewire\Component;
use App\Models\ProductosModel;
use Illuminate\Support\Facades\Auth;


class ListaProducto extends Component
{



    public function mount()
    {
        $this->rFiltros();
    }


    public $url;
    //filtros
    public $fBusqueda, $fEstado;

    public $detalle;

    public $paginate = 10;

    public function render()
    {
        $this->url = asset('storage/productos/')."/";

        if (Auth::check()) {
            // Creamos la consulta base que incluye las relaciones necesarias.
            $query = ProductosModel::with('categoria', 'marca', 'tipoProducto', 'unidad' );

            // Aplicamos los filtros según los valores de las propiedades del componente.
            if ($this->fBusqueda) {
                $query->where(function ($subquery) {
                    $subquery->where('nombre', 'like', '%' . $this->fBusqueda . '%')
                             ->orWhere('codigo', 'like', '%' . $this->fBusqueda . '%')
                             ->orWhere('detalle', 'like', '%' . $this->fBusqueda . '%');
                });
            }

            if ($this->fEstado !== '') {
                $query->where('estado', $this->fEstado);
            }

            // Paginamos el resultado de la consulta.
            $productos = $query->paginate($this->paginate);



            // Pasamos los productos a la vista.
            return view('livewire.lista-producto', [
                'productos' => $productos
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

    public function verDetalle($id)
    {
        $this->emit('loading');


        $this->detalle= ProductosModel::with('categoria', 'marca', 'tipoProducto', 'unidad', 'sucursal' )->where('id', $id)->first();
        if(!$this->detalle){
            $this->emit('doneLoading');
            session()->flash('message',
            'No se encontró el producto.');
        }else{
            $this->emit('doneLoading');
            $this->openModal();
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



}
