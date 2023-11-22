<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\VentasModel;
use App\Models\ComprasModel;
use App\Models\ProductoSucursalModel;
use Illuminate\Support\Facades\Auth;

class Tablero extends Component
{

    public $totalVentas, $totalCompras, $productosBajoStock;

    public $ventasDelDia;


    public function mount()
    {

        //fecha de ecuador
        date_default_timezone_set('America/Guayaquil');

        //suma del total de ventas del año actual
        $totalVentas = VentasModel::where('estados_cv_id', '<>', 5)->whereYear('fecha', date('Y'))->sum('total');

        //suma del total de compras del año actual
        $totalCompras = ComprasModel::where('estados_cv_id', '<>', 2)->whereYear('fecha', date('Y'))->sum('total');

        //contar  productos con stock bajo

        $productosBajoStock = ProductoSucursalModel::where('cantidad', '<', 3)->count();

        //ventas del dia
        $ventasDelDia = VentasModel::with('estadoCv', 'tipoVenta', 'cliente')->where('estados_cv_id', '<>', 5)->whereDate('fecha', date('Y-m-d'))
            ->orderBy('id', 'desc')->get();


        $this->totalVentas = $totalVentas;
        $this->totalCompras = $totalCompras;
        $this->productosBajoStock = $productosBajoStock;
        $this->ventasDelDia = $ventasDelDia;
    }

    public function render()
    {
        if (Auth::check()) {

            return view('livewire.tablero', ['unidades' => []]);
        } else {
            return redirect()->to('/login');
        }
    }
}
