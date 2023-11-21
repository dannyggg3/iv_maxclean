<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SucursalesModel;
use Illuminate\Support\Facades\Auth;

class Sucursales extends Component
{
    public $sucursalId, $local,$direccion,$devolucion, $establecimiento, $puntoEmision, $secuencial, $telefono, $email, $estado, $buscar;

    public $ftexto ,$fEstado;

    public $isOpen = false;

    public $paginate = 10;

    public function render()
    {
        if(Auth::check()){
            $user = Auth::user();

            $query = SucursalesModel::query();

            if ($this->ftexto) {
                $query->where(function ($subquery) {
                    $subquery->where('local', 'like', '%' . $this->ftexto . '%')
                             ->orWhere('establecimiento', 'like', '%' . $this->ftexto . '%')
                             ->orWhere('direccion', 'like', '%' . $this->ftexto . '%'); //$fEstado
                });
            }

            if ($this->fEstado != '') {
                $query->where('estado', $this->fEstado);
            }

            $sucursales = $query->paginate($this->paginate);


            return view('livewire.sucursales', [
                'sucursales' => $sucursales
            ]);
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
        $this->sucursalId = '';
        $this->local = '';
        $this->direccion = '';
        $this->devolucion = '';
        $this->establecimiento = '';
        $this->puntoEmision = '';
        $this->secuencial = '';
        $this->telefono = '';
        $this->email = '';
        $this->estado = 1;
    }

    public function store()
    {
        $this->validate([
            'local' => 'required',
            'establecimiento' => 'required',
            'puntoEmision' => 'required',
            'secuencial' => 'required',
            'telefono' => 'required',
            'email' => 'required|email',
            'direccion' => 'required',
            'devolucion' => 'required',
        ]);

        $this->emit('loading');

        SucursalesModel::updateOrCreate(['id' => $this->sucursalId], [
            'local' => $this->local,
            'establecimiento' => $this->establecimiento,
            'punto_emision' => $this->puntoEmision,
            'secuencial' => $this->secuencial,
            'telefono' => $this->telefono,
            'email' => $this->email,
            'estado' => $this->estado,
            'direccion' => $this->direccion,
            'devolucion' => $this->devolucion,
        ]);

        $this->emit('doneLoading');
        session()->flash('message',
            $this->sucursalId ? 'Sucursal actualizada.' : 'Sucursal creada.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {

        $this->emit('loading');

        $sucursal = SucursalesModel::findOrFail($id);
        $this->sucursalId = $id;
        $this->local = $sucursal->local;
        $this->establecimiento = $sucursal->establecimiento;
        $this->puntoEmision = $sucursal->punto_emision;
        $this->secuencial = $sucursal->secuencial;
        $this->telefono = $sucursal->telefono;
        $this->email = $sucursal->email;
        $this->estado = $sucursal->estado;
        $this->direccion = $sucursal->direccion;
        $this->devolucion = $sucursal->devolucion;
        $this->emit('doneLoading');
        $this->openModal();
    }

    public function delete($id)
    {
        SucursalesModel::find($id)->delete();
        session()->flash('message', 'Sucursal eliminada.');
    }

    public function estado($id)
    {
        $this->emit('loading');

        $sucursal = SucursalesModel::findOrFail($id);
        $sucursal->estado = $sucursal->estado == 1 ? 0 : 1;
        $sucursal->save();
        $this->emit('doneLoading');
        session()->flash('message', $sucursal->estado == 1 ? 'Sucursal activada.' : 'Sucursal desactivada.');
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

    public function rFiltros()
    {
        $this->buscar = "";
        $this->fEstado = "";
    }

}
