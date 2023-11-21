<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Models\MarcaModel;

class Marcas extends Component
{

    use WithFileUploads;

    public $marcaId, $marcaNombre, $marcaImagen, $marcaEstado;

    //filtros
    public $fMarca, $fEstado;

    public $isOpen = false;
    public $imagenCarga;
    public $url;
    public $paginate = 10;


    public function mount()
    {
        $this->rFiltros();
    }


    public function render()
    {
        //obten la url de las imagenes para presentar
        $this->url = asset('storage/marcas/');
        $this->url = $this->url."/";

        //varifica si esta logueado
        if(Auth::check()){
            //optiene el usuario logueado
            $user = Auth::user();

            $query = MarcaModel::query();

            if ($this->fMarca ) {
                $query->where('marca', 'like', '%' . $this->fMarca . '%');
            }

            if ($this->fEstado !== '') {
                $query->where('estado', $this->fEstado);
            }


            // $this->categorias = MarcaModel::all();

            $marcas = $query->paginate($this->paginate);

            return view('livewire.marcas', [
                'marcas' => $marcas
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



    }

    public function closeModal()
    {
        // $this->emit('table');
        $this->emit('closeModal');


    }

    private function resetInputFields()
    {
        $this->marcaId = '';
        $this->marcaNombre = '';
        $this->marcaImagen = '';
        $this->marcaEstado = 1;
        $this->imagenCarga = '';
    }

    public function store()
    {

        if($this->marcaId == ''){
            $this->validate([
                'marcaNombre' => 'required',
                'marcaEstado' => 'required',
                'imagenCarga' => 'image|max:1024',
            ]);
        }else{
            $this->validate([
                'marcaNombre' => 'required',
                'marcaEstado' => 'required',
            ]);
        }

        $this->emit('loading');

        if($this->imagenCarga != null){
            $this->imagenCarga->store('marcas', 'public');
            $this->marcaImagen = $this->imagenCarga->hashName();
        }


        MarcaModel::updateOrCreate(['id' => $this->marcaId], [
            'marca' => $this->marcaNombre,
            'imagen' => $this->marcaImagen,
            'estado' => $this->marcaEstado,
        ]);

        $this->emit('doneLoading');
        session()->flash('message',
            $this->marcaId ? 'Marca actualizada.' : 'Marca creada.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {

        $this->emit('loading');

        $marca = MarcaModel::findOrFail($id);
        $this->marcaId = $id;
        $this->marcaNombre = $marca->marca;
        $this->marcaImagen = $marca->imagen;
        $this->marcaEstado = $marca->estado;

        $this->emit('doneLoading');
        $this->openModal();
    }

    public function delete($id)
    {
        MarcaModel::find($id)->delete();
        session()->flash('message', 'Marca eliminada.');
    }

    //ACTIVAR Y DESACTIVAR CATEGORIA
    public function estado($id)
    {

        $this->emit('loading');

        $marca = MarcaModel::findOrFail($id);
        if ($marca->estado == 1) {
            $marca->estado = 0;
            $marca->save();
            $this->emit('doneLoading');
            session()->flash('message', 'Marca desactivada.');
        } else {
            $marca->estado = 1;
            $marca->save();
            $this->emit('doneLoading');
            session()->flash('message', 'Marca activada.');
        }
    }


    public function rFiltros(){
        $this->fMarca="";
        $this->fEstado="";
        // $this->categorias = MarcaModel::all();
    }



}
