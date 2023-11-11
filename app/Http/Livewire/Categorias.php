<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Categorias extends Component
{
    public function render()
    {


        //varifica si esta logueado
        if(Auth::check()){
            //optiene el usuario logueado
            $user = Auth::user();
            return view('livewire.categorias');
        }else{
            return redirect()->to('/login');
        }


    }
}
