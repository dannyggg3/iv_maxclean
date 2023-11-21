<?php

namespace App\Http\Livewire;


use App\Models\ClientesModel;
use App\Models\TipoIdentificacionModel;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Utils;

class Clientes extends Component
{
    public $clienteId, $clienteDocumento, $clienteNombre, $clienteDireccion, $clienteCiudad, $clienteTelefono, $clienteEmail, $clienteEstado, $clienteTipoIdentificacion, $buscar;

    //filtros
    public $ftexto, $fEstado;

    public $isOpen = false;

    public $paginate = 10;


    public function render()
    {

        //verifica si esta loguado si no a la rura /login
        if(Auth::check()){
            //optiene el usuario logueado
            $user = Auth::user();

            //obtiene los clientes con el tipo de identificacion y el query

            //el campo id es string y no autoincrementable
            $tipoIdentificacion = TipoIdentificacionModel::all();

            $query = ClientesModel::query();

            if ($this->ftexto !=='') {

                //busca en la columna nombre y documento
                $query->orWhere('documento', 'like', '%' . $this->ftexto . '%');
                $query->orWhere('nombre', 'like', '%' . $this->ftexto . '%');
            }

            if ($this->fEstado !== '') {
                $query->where('estado', $this->fEstado);
            }


            $clientes = $query->paginate($this->paginate);

            return view('livewire.clientes', [
                'clientes' =>  $clientes,
                'tipoIdentificacion' => $tipoIdentificacion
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
        $this->clienteId = '';
        $this->clienteDocumento = '';
        $this->clienteNombre = '';
        $this->clienteDireccion = '';
        $this->clienteCiudad = '';
        $this->clienteTelefono = '';
        $this->clienteEmail = '';
        $this->clienteEstado = 1;
        $this->clienteTipoIdentificacion = '05';

    }

    public function store()
    {






        $this->validate([
            'clienteDocumento' => 'required',
            'clienteNombre' => 'required',
            'clienteDireccion' => 'required',
            'clienteCiudad' => 'required',
            'clienteTelefono' => 'required',
            'clienteEmail' => 'required|email',
            'clienteTipoIdentificacion' => 'required',
        ]);

        if(!$this->clienteId){
            $this->validate([
                'clienteDocumento' => 'required|unique:clientes,documento',
            ]);
        }

        $this->emit('loading');

        //validar cedula oa ruc

        if($this->clienteTipoIdentificacion == '05'){
            if(!Utils::validaCedula($this->clienteDocumento)){
                $this->emit('doneLoading');
                session()->flash('messageDoc', 'Cedula incorrecta.');
                return;

            }
        }else if($this->clienteTipoIdentificacion == '04'){
            if(!Utils::validaRuc($this->clienteDocumento)){
                $this->emit('doneLoading');
                session()->flash('messageDoc', 'Ruc incorrecto.');
                return;
            }
        }




        ClientesModel::updateOrCreate(['id' => $this->clienteId], [
            'documento' => $this->clienteDocumento,
            'nombre' => $this->clienteNombre,
            'direccion' => $this->clienteDireccion,
            'ciudad' => $this->clienteCiudad,
            'telefono' => $this->clienteTelefono,
            'email' => $this->clienteEmail,
            'estado' => $this->clienteEstado,
            'id_tipo_identificacion' => $this->clienteTipoIdentificacion,
        ]);

        $this->emit('doneLoading');
        session()->flash('message',
            $this->clienteId ? 'Cliente actualizado.' : 'Cliente creado.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {

        $this->emit('loading');

        $cliente = ClientesModel::findOrFail($id);
        $this->clienteId = $id;
        $this->clienteDocumento = $cliente->documento;
        $this->clienteNombre = $cliente->nombre;
        $this->clienteDireccion = $cliente->direccion;
        $this->clienteCiudad = $cliente->ciudad;
        $this->clienteTelefono = $cliente->telefono;
        $this->clienteEmail = $cliente->email;
        $this->clienteEstado = $cliente->estado;
        $this->clienteTipoIdentificacion = $cliente->id_tipo_identificacion;
        $this->emit('doneLoading');
        $this->openModal();
    }

    public function delete($id)
    {
        ClientesModel::find($id)->delete();
        session()->flash('message', 'Cliente eliminado.');
    }

    //ACTIVAR Y DESACTIVAR CATEGORIA
    public function estado($id)
    {

        $this->emit('loading');

        $categoria = ClientesModel::findOrFail($id);
        if ($categoria->estado == 1) {
            $categoria->estado = 0;
            $categoria->save();
            $this->emit('doneLoading');
            session()->flash('message', 'Cliente desactivado.');
        } else {
            $categoria->estado = 1;
            $categoria->save();
            $this->emit('doneLoading');
            session()->flash('message', 'Cliente activado.');
        }
    }



    public function rFiltros(){
        $this->ftexto = "";
        $this->fEstado = "";
    }

}
