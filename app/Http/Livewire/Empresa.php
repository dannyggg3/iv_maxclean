<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\EmpresaModel;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;


class Empresa extends Component
{

    public $ruc,$razonSocial,$nombreComercial,$direccion,$obligadoContabilidad,$ambiente,$correo,$telefono,$logo,$firmaElectronica,$claveFirma,$regimen;



    public function mount(){

        $datos=EmpresaModel::where('id',1)->first();
        $this->ruc=$datos->ruc;
        $this->razonSocial=$datos->razon_social;
        $this->nombreComercial=$datos->nombre_comercial;
        $this->direccion=$datos->direccion;
        $this->obligadoContabilidad=$datos->obligado_contabilidad;
        $this->ambiente=$datos->ambiente;
        $this->correo=$datos->correo;
        $this->telefono=$datos->telefono;
        $this->logo=$datos->logo;
        $this->firmaElectronica=$datos->firma_electronica;
        $this->claveFirma=$datos->clave_firma;
        $this->regimen=$datos->regimen;


    }


    public function render()
    {
         //varifica si esta logueado
         if(Auth::check()){
            //optiene el usuario logueado
            $user = Auth::user();
            return view('livewire.empresa');

        }else{
            return redirect()->to('/login');
        }


    }

    public function editar(){

        //valida todos los campos
     $errores=   $this->validate([
            'ruc' => 'required',
            'razonSocial' => 'required',
            'nombreComercial' => 'required',
            'direccion' => 'required',
            'obligadoContabilidad' => 'required',
            'ambiente' => 'required',
            'correo' => 'required|email',
            'telefono' => 'required|numeric',
            'regimen' => 'required',
            'claveFirma' => 'required',
        ]);



        $this->emit('loading');


        $datos=EmpresaModel::where('id',1)->first();
        $datos->ruc=$this->ruc;
        $datos->razon_social=$this->razonSocial;
        $datos->nombre_comercial=$this->nombreComercial;
        $datos->direccion=$this->direccion;
        $datos->obligado_contabilidad=$this->obligadoContabilidad;
        $datos->ambiente=$this->ambiente;
        $datos->correo=$this->correo;
        $datos->telefono=$this->telefono;
        $datos->logo=$this->logo;
        $datos->firma_electronica=$this->firmaElectronica;
        $datos->clave_firma=$this->claveFirma;
        $datos->regimen=$this->regimen;
        $datos->save();
        $this->emit('doneLoading');
        session()->flash('message',
       'Datos actualizados correctamente.');

    }
}
