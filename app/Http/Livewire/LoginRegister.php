<?php

namespace App\Http\Livewire;

use Hash;
use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Mail\RecuperarClave;
use Illuminate\Support\Facades\Mail;


class LoginRegister extends Component
{
    public $users, $email, $password, $name;
    public $registerForm = false;

    public $emailRecupera;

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


    public function recuperar()
    {
        $this->validate([
            'emailRecupera' => 'required|email',
        ]);

        $user = User::where('email', $this->emailRecupera)->first();

        if ($user) {

            $data = new \stdClass();
            $data->email = $user->email;
            $data->clave = $user->clave;

            //envia el correo con la clave

            Mail::to($user->email)->send(new RecuperarClave($data));
            session()->flash('message', "Se ha enviado un correo con la nueva clave.");
        } else {
            session()->flash('error', 'No se ha encontrado el correo.');

            $this->emailRecupera = '';
        }

        $this->closeModal();
    }
}
