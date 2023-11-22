<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\ProductosModel;

class ReporteProductos extends Component
{


    public $productos;

    public function render()
    {

        //quiero hacer un join de productos, productos_sucursal y sucursales

        $this->productos = ProductosModel::join('producto_sucursal', 'productos.id', '=', 'producto_sucursal.productos_id')
            ->join('sucursales', 'producto_sucursal.sucursales_id', '=', 'sucursales.id')->get();

        return view('livewire.reporte-productos');
    }
}
