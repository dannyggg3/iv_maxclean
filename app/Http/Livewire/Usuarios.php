<?php

namespace App\Http\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class Usuarios extends Component
{

    use WithPagination;

    public $usuarioId, $name, $email, $password, $rol_id, $estado, $sucursales_id, $clave;
    public $ftexto, $fEstado;

    public $isOpen = false;

    public $paginate = 10;

    public $sucursales, $roles;

    public function mount()
    {
        $this->ftexto = '';
        $this->fEstado = '';

        $this->sucursales = \App\Models\SucursalesModel::all();
        $this->roles = \App\Models\RolModel::all();
    }




    public function render()
    {
        if (Auth::check()) {

            $query = User::query();

            //join sucursales y roles
            $query->join('sucursales', 'users.sucursales_id', '=', 'sucursales.id')
                ->join('roles', 'users.rol_id', '=', 'roles.id')
                ->select('users.*', 'sucursales.local as sucursal', 'roles.rol as rol');

            if ($this->ftexto != '') {
                $query->where(function ($subquery) {
                    $subquery->where('name', 'like', '%' . $this->ftexto . '%')
                        ->orWhere('email', 'like', '%' . $this->ftexto . '%'); //$fEstado
                });
            }

            if ($this->fEstado != '') {
                $query->where('users.estado', $this->fEstado);
            }

            $usuarios = $query->paginate($this->paginate);

            return view('livewire.usuarios', ['usuarios' => $usuarios]);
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
        $this->usuarioId = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->rol_id = '';
        $this->estado = 1;
        $this->sucursales_id = '';
        $this->clave = '';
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
            'email' => 'required',
            'clave' => 'required',
            'rol_id' => 'required',
            'estado' => 'required',
            'sucursales_id' => 'required'

        ]);


        $this->emit('loading');
        //crear un nuevo usuario de laravel

        User::updateOrCreate(['id' => $this->usuarioId], [
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->clave),
            'clave' => $this->clave,
            'rol_id' => $this->rol_id,
            'estado' => $this->estado,
            'sucursales_id' => $this->sucursales_id,
        ]);
        $this->emit('doneLoading');
        session()->flash(
            'message',
            $this->usuarioId ? 'Usuario actualizada.' : 'Usuario creada.'
        );

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $this->emit('loading');

        $usuario = User::findOrFail($id);
        $this->usuarioId = $id;
        $this->name = $usuario->name;
        $this->email = $usuario->email;
        $this->rol_id = $usuario->rol_id;
        $this->estado = $usuario->estado;
        $this->sucursales_id = $usuario->sucursales_id;
        $this->clave = $usuario->clave;
        $this->emit('doneLoading');
        $this->openModal();
    }

    public function estado($id)
    {
        $this->emit('loading');

        $usuario = User::findOrFail($id);
        $usuario->estado = $usuario->estado == 1 ? 0 : 1;
        $usuario->save();
        $this->emit('doneLoading');
        session()->flash('message', $usuario->estado == 1 ? 'Usuario activado.' : 'Usuario desactivado.');
    }

    public function rFiltros()
    {
        $this->ftexto = '';
        $this->fEstado = '';
    }
}
