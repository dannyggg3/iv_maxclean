<?php

namespace App\Http\Livewire;

use App\Models\CategoriaModel;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;

class Categorias extends Component
{

    use WithFileUploads;

    public $categoriaId, $categoriaNombre, $categoriaImagen, $categoriaEstado, $buscar;
    public $isOpen = false;
    public $imagenCarga;
    public $url;

    //filtros
    public $fCategoria, $fEstado;

     public $paginate = 10;

    public function mount()
    {
        $this->rFiltros();
    }


    public function render()
    {

        //obten la url de las imagenes para presentar
        $this->url = asset('storage/categorias/');
        $this->url = $this->url."/";

        //varifica si esta logueado
        if(Auth::check()){
            //optiene el usuario logueado
            $user = Auth::user();

            $query = CategoriaModel::query();

            if ($this->fCategoria) {
                $query->where('categoria', 'like', '%' . $this->fCategoria . '%');
            }

            if ($this->fEstado !== '') {
                $query->where('estado', $this->fEstado);
            }

            $categorias = $query->paginate($this->paginate);

            // $this->categorias = CategoriaModel::all();


            return view('livewire.categorias', [
                'categorias' => $categorias
            ]);

        }else{
            return redirect()->to('/login');
        }
    }

    public function create()
    {

        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        // $this->emit('table');
        $this->emit('openModal');

        $this->dispatchBrowserEvent('refreshComponent', ['componentName' => '#myTable']);

    }

    public function closeModal()
    {
        // $this->emit('table');
        $this->emit('closeModal');

        $this->dispatchBrowserEvent('refreshComponent', ['componentName' => '#myTable']);
    }

    private function resetInputFields()
    {
        $this->categoriaId = '';
        $this->categoriaNombre = '';
        $this->categoriaImagen = '';
        $this->imagenCarga = null;
        $this->categoriaEstado = 1;
    }

    public function store()
    {

        if($this->categoriaId == ''){
            $this->validate([
                'categoriaNombre' => 'required',
                'categoriaEstado' => 'required',
                'imagenCarga' => 'image|max:1024',
            ]);
        }else{
            $this->validate([
                'categoriaNombre' => 'required',
                'categoriaEstado' => 'required',
            ]);
        }

        $this->emit('loading');


        if($this->imagenCarga != null){
            $this->imagenCarga->store('categorias', 'public');
            $this->categoriaImagen = $this->imagenCarga->hashName();
        }


        CategoriaModel::updateOrCreate(['id' => $this->categoriaId], [
            'categoria' => $this->categoriaNombre,
            'imagen' => $this->categoriaImagen,
            'estado' => $this->categoriaEstado,
        ]);

        $this->emit('doneLoading');
        session()->flash('message',
            $this->categoriaId ? 'Categoría actualizada.' : 'Categoría creada.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {


        $this->emit('loading');

        $categoria = CategoriaModel::findOrFail($id);
        $this->categoriaId = $id;
        $this->categoriaNombre = $categoria->categoria;
        $this->categoriaImagen = $categoria->imagen;
        $this->categoriaEstado = $categoria->estado;

        $this->emit('doneLoading');
        $this->openModal();
    }

    public function delete($id)
    {
        CategoriaModel::find($id)->delete();
        session()->flash('message', 'Categoría eliminada.');
    }

    //ACTIVAR Y DESACTIVAR CATEGORIA
    public function estado($id)
    {

        $this->emit('loading');


        $categoria = CategoriaModel::findOrFail($id);
        if ($categoria->estado == 1) {
            $categoria->estado = 0;
            $categoria->save();
            $this->emit('doneLoading');
            session()->flash('message', 'Categoría desactivada.');
        } else {
            $categoria->estado = 1;
            $categoria->save();
            $this->emit('doneLoading');
            session()->flash('message', 'Categoría activada.');
        }

    }


    public function rFiltros(){
        $this->fCategoria="";
        $this->fEstado="";
        // $this->categorias = CategoriaModel::all();
    }


}
