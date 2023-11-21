<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\ProductosModel;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Models\CategoriaModel;
use App\Models\MarcaModel;
use App\Models\TipoProductoModel;
use App\Models\UnidadesModel;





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
            $lote_fecha=0,
            $estado,
            $tipo_producto_id,
            $unidades_id,
            $tiene_iva,
            $iva_incluido;

    public $isOpen = false;
    public $imagenCarga;
    public $url;

    //filtros
    public $fBusqueda, $fEstado;

    public $paginate = 10;

    //LLAVES
    public $categorias, $marcas, $tipoProductos, $unidades;

    public function mount()
    {
        //valida si existe una variable en la url
        if(isset($_GET['productoId'])){
            $this->productoId = $_GET['productoId'];
            $this->cargarProducto($this->productoId);
        }
        $this->cargarDatos();
    }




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
        $this->lote_fecha = 0;
        $this->estado = '';
        $this->tipo_producto_id = '';
        $this->unidades_id = '';
        $this->iva_incluido = '';
        $this->tiene_iva = '';

    }

    public function store()
    {



        if($this->productoId == ''){
            $this->validate([
                'nombre' => 'required|min:3|max:200|unique:productos,nombre',
                'codigo' => 'required|min:3|max:40|unique:productos,codigo',
                'costo' => 'required|numeric',
                'precio' => 'required|numeric',
                'detalle' => 'required|min:3|max:200',

                'estado' => 'required',
                'iva_incluido' => 'required',
                'categorias_id' => 'required',
                'marcas_id' => 'required',
                'tipo_producto_id' => 'required',
                'unidades_id' => 'required',
                'imagenCarga' => 'image|max:1024',
                'tiene_iva' => 'required',
            ]);
        }else{
            $this->validate([
                'nombre' => 'required|min:3',
                'codigo' => 'required|min:3',
                'costo' => 'required|numeric',
                'precio' => 'required|numeric',
                'cantidad_alerta' => 'required',
                'detalle' => 'required',

                'estado' => 'required',
                'iva_incluido' => 'required',
                'categorias_id' => 'required',
                'marcas_id' => 'required',
                'tipo_producto_id' => 'required',
                'unidades_id' => 'required',
                'tiene_iva' => 'required',
            ]);
        }

        $this->emit('loading');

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
            'tiene_iva' => $this->tiene_iva,
        ]);


          $this->emit('doneLoading');

        session()->flash('message',
            $this->productoId ? 'Producto actualizado' : 'Producto creada.');
        $this->resetInputFields();
    }

    public function cargarDatos(){
        $this->emit('loading');

        $this->categorias = CategoriaModel::where('estado', 1)->get();
        $this->marcas = MarcaModel::where('estado', 1)->get();
        $this->tipoProductos = TipoProductoModel::all();
        $this->unidades = UnidadesModel::where('estado', 1)->get();
        $this->emit('doneLoading');
    }

    public function cargarProducto($id){

        $this->emit('loading');


        $producto = ProductosModel::find($id);

        if(!$producto){
            $this->emit('doneLoading');
            session()->flash('message','Producto no encontrado.');
        }else{
            $this->productoId = $producto->id;
            $this->categorias_id = $producto->categorias_id;
            $this->marcas_id = $producto->marcas_id;
            $this->nombre = $producto->nombre;
            $this->codigo = $producto->codigo;
            $this->costo = $producto->costo;
            $this->precio = $producto->precio;
            $this->cantidad_alerta = $producto->cantidad_alerta;
            $this->ubicacion = $producto->ubicacion;
            $this->imagen = $producto->imagen;
            $this->detalle = $producto->detalle;
            $this->lote_fecha = $producto->lote_fecha;
            $this->estado = $producto->estado;
            $this->tipo_producto_id = $producto->tipo_producto_id;
            $this->unidades_id = $producto->unidades_id;
            $this->iva_incluido = $producto->iva_incluido;
            $this->tiene_iva = $producto->tiene_iva;
            $this->emit('doneLoading');
        }
    }

    public function generarCodigo(){
        $this->codigo = uniqid();
    }
}
