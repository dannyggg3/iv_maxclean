<?php

namespace App\Http\Livewire;

use App\Models\ProveedorModel;
use App\Models\TipoIdentificacionModel;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Utils;

class Proveedores extends Component
{

    public $proveedorId, $proveedorDocumento, $proveedorNombre, $proveedorDireccion, $proveedorEmpresa, $proveedorTelefono, $proveedorCorreo, $proveedorEstado, $proveedorTipoIdentificacionId;
    public $isOpen = false;

    // Filtros
    public $ftexto, $fEstado;

    public $paginate = 10;



    public function render()
    {
        if (Auth::check()) {
            $user = Auth::user();

            $tipoIdentificacion = TipoIdentificacionModel::all();
            $query = ProveedorModel::query();

            if ($this->ftexto) {
                $query->where(function ($subquery) {
                    $subquery->where('documento', 'like', '%'.$this->ftexto.'%')
                             ->orWhere('nombre', 'like', '%'.$this->ftexto.'%')
                             ->orWhere('empresa', 'like', '%'.$this->ftexto.'%');
                });
            }

            if ($this->fEstado != '') {
                $query->where('estado', $this->fEstado);
            }

            $proveedores = $query->paginate($this->paginate);

            return view('livewire.proveedores', [
                'proveedores' => $proveedores,
                'tipoIdentificacion' => $tipoIdentificacion
            ]);
        } else {
            return redirect()->route('login');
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
        $this->proveedorId = '';
        $this->proveedorDocumento = '';
        $this->proveedorNombre = '';
        $this->proveedorDireccion = '';
        $this->proveedorEmpresa = '';
        $this->proveedorTelefono = '';
        $this->proveedorCorreo = '';
        $this->proveedorEstado = 1;
        $this->proveedorTipoIdentificacionId = '05';

    }

    public function store()
    {

        $this->validate([
            'proveedorDocumento' => 'required',
            'proveedorNombre' => 'required',
            'proveedorDireccion' => 'required',
            'proveedorEmpresa' => 'required',
            'proveedorTelefono' => 'required',
            'proveedorCorreo' => 'required|email',
            'proveedorEstado' => 'required',
            'proveedorTipoIdentificacionId' => 'required',
        ]);

        $this->emit('loading');


        if(!$this->proveedorId){
            $this->validate([
                'proveedorDocumento' => 'required|unique:proveedores,documento',
            ]);
        }

        if($this->proveedorTipoIdentificacionId == '05'){
            if(!Utils::validaCedula($this->proveedorDocumento)){
                $this->emit('doneLoading');
                session()->flash('messageDoc', 'Cedula incorrecta.');
                return;

            }
        }else if($this->proveedorTipoIdentificacionId == '04'){
            if(!Utils::validaRuc($this->proveedorDocumento)){
                $this->emit('doneLoading');
                session()->flash('messageDoc', 'Ruc incorrecto.');
                return;
            }
        }


        ProveedorModel::updateOrCreate(['id' => $this->proveedorId], [
            'documento' => $this->proveedorDocumento,
            'nombre' => $this->proveedorNombre,
            'direccion' => $this->proveedorDireccion,
            'empresa' => $this->proveedorEmpresa,
            'telefono' => $this->proveedorTelefono,
            'correo' => $this->proveedorCorreo,
            'estado' => $this->proveedorEstado,
            'tipo_identificacion_id' => $this->proveedorTipoIdentificacionId,
        ]);

        $this->emit('doneLoading');
        session()->flash('message',
            $this->proveedorId ? 'Cliente actualizado.' : 'Cliente creado.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {

        $this->emit('loading');

        $proveedor = ProveedorModel::findOrFail($id);

        $this->proveedorId = $id;
        $this->proveedorDocumento = $proveedor->documento;
        $this->proveedorNombre = $proveedor->nombre;
        $this->proveedorDireccion = $proveedor->direccion;
        $this->proveedorEmpresa = $proveedor->empresa;
        $this->proveedorTelefono = $proveedor->telefono;
        $this->proveedorCorreo = $proveedor->correo;
        $this->proveedorEstado = $proveedor->estado;
        $this->proveedorTipoIdentificacionId = $proveedor->tipo_identificacion_id;

        $this->emit('doneLoading');
        $this->openModal();
    }

    public function delete($id)
    {
        ProveedorModel::find($id)->delete();
        session()->flash('message', 'Proveedor eliminado.');
    }

    //ACTIVAR Y DESACTIVAR CATEGORIA
    public function estado($id)
    {
        $proveedor = ProveedorModel::findOrFail($id);
        if ($proveedor->estado == 1) {
            $proveedor->estado = 0;
            $proveedor->save();
            session()->flash('message', 'Proveedor desactivado.');
        } else {
            $proveedor->estado = 1;
            $proveedor->save();
            session()->flash('message', 'Proveedor activado.');
        }
    }



    public function rFiltros(){
        $this->ftexto = "";
        $this->fEstado = "";
    }
}
