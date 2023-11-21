<?php

namespace App\Http\Livewire;

use App\Models\VentasModel;
use App\Models\VentasDetalleModel;
use App\Models\ProductosModel;
use App\Models\EmpresaModel;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Utils;



class Recibo extends Component
{


    public $empresa, $venta, $detalle;

    public function mount()
    {

        if ($_GET['id'] == null) {
            return redirect()->to('/lista-ventas');
        }

        $idVenta = $_GET['id'];


        $this->empresa = EmpresaModel::first();
        $this->venta = VentasModel::with('sucursal', 'pago', 'cliente')->where('id', '=', $idVenta)->first();
        $this->detalle = VentasDetalleModel::with('productoSucursal')->where('ventas_id', '=', $idVenta)->get();


        //recorre el detalle para agregar el nombre del producto
        foreach ($this->detalle as $key => $value) {
            $producto = ProductosModel::where('id', '=', $value->productoSucursal->productos_id)->first();

            //agregar el nombre del producto
            $value->productoSucursal->producto = $producto->nombre;
        }
    }


    public function render()
    {
        return view('livewire.recibo');
    }
}
