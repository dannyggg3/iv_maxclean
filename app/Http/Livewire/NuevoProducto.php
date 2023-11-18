<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\ProductosModel;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class NuevoProducto extends Component
{

    use WithFileUploads;

    public $productoId,
            $categorias_id,
            $marcas_id,
            $nombre,
            $codigo,
            $costo,
            $precio,
            $cantidad_alerta,
            $ubicacion,
            $imagen,
            $detalle,
            $lote_fecha,
            $estado,
            $tipo_producto_id,
            $unidades_id,
            $iva_incluido;

    public $isOpen = false;
    public $imagenCarga;
    public $url;

    //filtros
    public $fBusqueda, $fEstado;

     public $paginate = 10;



    public function render()
    {

        //obten la url de las imagenes para presentar
        $this->url = asset('storage/productos/');
        $this->url = $this->url."/";

        //varifica si esta logueado
        if(Auth::check()){
            //optiene el usuario logueado
            $user = Auth::user();

            $query = ProductosModel::query();

            if ($this->fBusqueda) {
                $query->where(function ($subquery) {
                    $subquery->where('nombre', 'like', '%'.$this->ftexto.'%')
                             ->orWhere('codigo', 'like', '%'.$this->ftexto.'%')
                             ->orWhere('detalle', 'like', '%'.$this->ftexto.'%');
                });
            }

            if ($this->fEstado !== '') {
                $query->where('estado', $this->fEstado);
            }

            $productos = $query->paginate($this->paginate);


            return view('livewire.nuevo-producto', [
                'productos' => $productos
            ]);

        }else{
            return redirect()->to('/login');
        }
    }

    private function resetInputFields()
    {
        $this->productoId = '';
        $this->categorias_id = '';
        $this->marcas_id = '';
        $this->nombre = '';
        $this->codigo = '';
        $this->costo = '';
        $this->precio = '';
        $this->cantidad_alerta = '';
        $this->ubicacion = '';
        $this->imagen = '';
        $this->detalle = '';
        $this->lote_fecha = '';
        $this->estado = '';
        $this->tipo_producto_id = '';
        $this->unidades_id = '';
        $this->iva_incluido = '';

    }

    public function store()
    {

        if($this->productoId == ''){
            $this->validate([
                'nombre' => 'required|min:3|max:200',
                'codigo' => 'required|min:3|max:40',
                'costo' => 'required|numeric',
                'precio' => 'required|numeric',
                'detalle' => 'required|min:3|max:200',
                'lote_fecha' => 'required',
                'estado' => 'required',
                'iva_incluido' => 'required',
                'categorias_id' => 'required',
                'marcas_id' => 'required',
                'tipo_producto_id' => 'required',
                'unidades_id' => 'required',
                'imagenCarga' => 'image|max:1024',
            ]);
        }else{
            $this->validate([
                'nombre' => 'required',
                'codigo' => 'required',
                'costo' => 'required',
                'precio' => 'required',
                'cantidad_alerta' => 'required',
                'ubicacion' => 'required',
                'detalle' => 'required',
                'lote_fecha' => 'required',
                'estado' => 'required',
                'iva_incluido' => 'required',
                'categorias_id' => 'required',
                'marcas_id' => 'required',
                'tipo_producto_id' => 'required',
                'unidades_id' => 'required',
            ]);
        }



        if($this->imagenCarga != null){
            $this->imagenCarga->store('productos', 'public');
            $this->imagen = $this->imagenCarga->hashName();
        }


        ProductosModel::updateOrCreate(['id' => $this->productoId], [
            'categorias_id' => $this->categorias_id,
            'marcas_id' => $this->marcas_id,
            'nombre' => $this->nombre,
            'codigo' => $this->codigo,
            'costo' => $this->costo,
            'precio' => $this->precio,
            'cantidad_alerta' => $this->cantidad_alerta,
            'ubicacion' => $this->ubicacion,
            'imagen' => $this->imagen,
            'detalle' => $this->detalle,
            'lote_fecha' => $this->lote_fecha,
            'estado' => $this->estado,
            'tipo_producto_id' => $this->tipo_producto_id,
            'unidades_id' => $this->unidades_id,
            'iva_incluido' => $this->iva_incluido,
        ]);


        session()->flash('message',
            $this->categoriaId ? 'Producto actualizado' : 'Producto creada.');
        $this->resetInputFields();
    }

}
