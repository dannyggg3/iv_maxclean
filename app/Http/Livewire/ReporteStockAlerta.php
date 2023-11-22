<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\ProductosModel;
use Illuminate\Support\Facades\DB;

class ReporteStockAlerta extends Component
{
    public $productos;

    public function render()
    {

        //quiero hacer un join de productos, productos_sucursal y sucursales


        //select * from `productos`
        // inner join `producto_sucursal` on `productos`.`id` = `producto_sucursal`.`productos_id`
        // inner join `sucursales` on `producto_sucursal`.`sucursales_id` = `sucursales`.`id`
        // where `productos`.`cantidad_alerta` >= producto_sucursal.cantidad



        //ejecutar sql nativo
        $this->productos = DB::select('select * from `productos`
        inner join `producto_sucursal` on `productos`.`id` = `producto_sucursal`.`productos_id`
         inner join `sucursales` on `producto_sucursal`.`sucursales_id` = `sucursales`.`id`
         where `productos`.`cantidad_alerta` >= producto_sucursal.cantidad');





        // $this->productos = ProductosModel::join('producto_sucursal', 'productos.id', '=', 'producto_sucursal.productos_id')
        //     ->join('sucursales', 'producto_sucursal.sucursales_id', '=', 'sucursales.id')
        //     ->where('productos.cantidad_alerta', '>', 'producto_sucursal.cantidad');

        // //get sql
        // dd($this->productos->toSql());





        return view('livewire.reporte-stock-alerta');
    }
}
