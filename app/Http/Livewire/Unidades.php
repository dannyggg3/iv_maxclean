<?php

namespace App\Http\Livewire;


use Livewire\Component;
use App\Models\UnidadesModel;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Unidades extends Component
{
    use WithPagination;

    public $unidadId, $unidad, $estado, $simbolo, $buscar;
    public $ftexto, $fEstado;

    public $isOpen = false;

    public $paginate = 10;

    public function render()
    {
        if (Auth::check()) {

            $query = UnidadesModel::query();

            if ($this->ftexto != '') {
                $query->where(function ($subquery) {
                    $subquery->where('unidad', 'like', '%' . $this->ftexto . '%')
                        ->orWhere('simbolo', 'like', '%' . $this->ftexto . '%'); //$fEstado
                });
            }

            if ($this->fEstado != '') {
                $query->where('estado', $this->fEstado);
            }

            $unidades = $query->paginate($this->paginate);

            return view('livewire.unidades', ['unidades' => $unidades]);
        } else {
            return redirect()->to('/login');
        }
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    private function resetInputFields()
    {
        $this->unidadId = null;
        $this->unidad = '';
        $this->estado = 1;
        $this->simbolo = '';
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

    public function store()
    {
        $this->validate([
            'unidad' => 'required',
            'estado' => 'required',

        ]);
        $this->emit('loading');


        UnidadesModel::updateOrCreate(['id' => $this->unidadId], [
            'unidad' => $this->unidad,
            'estado' => $this->estado,
            'simbolo' => $this->simbolo,
        ]);

        $this->emit('doneLoading');
        session()->flash(
            'message',
            $this->unidadId ? 'Unidad actualizada.' : 'Unidad creada.'
        );

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $this->emit('loading');

        $unidad = UnidadesModel::findOrFail($id);
        $this->unidadId = $id;
        $this->unidad = $unidad->unidad;
        $this->estado = $unidad->estado;
        $this->simbolo = $unidad->simbolo;
        $this->emit('doneLoading');
        $this->openModal();
    }

    public function estado($id)
    {
        $this->emit('loading');

        $unidad = UnidadesModel::findOrFail($id);
        $unidad->estado = $unidad->estado == 1 ? 0 : 1;
        $unidad->save();
        $this->emit('doneLoading');
        session()->flash('message', $unidad->estado == 1 ? 'Unidad activada.' : 'Unidad desactivada.');
    }

    public function delete($id)
    {
        UnidadesModel::find($id)->delete();
        session()->flash('message', 'Unidad eliminada.');
    }

    public function rFiltros()
    {
        $this->ftexto = '';
        $this->fEstado = '';
    }
}
