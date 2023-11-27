<?php

namespace App\Http\Livewire;

use Hash;
use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class LoginRegister extends Component
{
    public $users, $email, $password, $name;
    public $registerForm = false;

    public function render()
    {
        return view('livewire.login-register');
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
    }

    public function login()
    {
        $validatedDate = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(array('email' => $this->email, 'password' => $this->password, 'estado' => 1))) {
            session()->flash('message', "Bienvenido.");
            //guardar usuario registrado en variable de sesion
            $this->users = Auth::user();
            //redireccionar a la pagina de inicio
            return redirect()->to('/tablero');
        } else {
            session()->flash('error', 'Error de clave o usuario, o usuario inactivo.');
        }
    }

    public function register()
    {
        $this->registerForm = !$this->registerForm;
    }
}
