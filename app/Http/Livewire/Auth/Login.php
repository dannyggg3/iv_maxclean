<?php

namespace App\Http\Livewire\Auth;
use Illuminate\Support\Facades\Auth;

use Livewire\Component;

class Login extends Component
{
    public $email = '';
    public $password = '';

    public function submit()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            $this->addError('auth', 'Las credenciales proporcionadas no son correctas.');
            return;
        }

        return redirect()->intended('dashboard');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
