<?php

namespace App\Http\Livewire;

use App\Models\ComprasDetalleModel;
use App\Models\DevolucionDetalleModel;
use App\Models\ProductosModel;
use App\Models\VentasDetalleModel;
use Livewire\Component;

class ReporteGanancia extends Component
{



    public $productos;

    public function render()
    {

        //quiero hacer un join de productos, productos_sucursal y sucursales

        $this->productos = ProductosModel::join('producto_sucursal', 'productos.id', '=', 'producto_sucursal.productos_id')
            ->join('sucursales', 'producto_sucursal.sucursales_id', '=', 'sucursales.id')->get();

        //recorrer productos y sumar ganancias
        $ganancia = 0;
        $compras = 0;
        $ventas = 0;
        $devoluciones = 0;



        foreach ($this->productos as $producto) {



            $ganancia = 0;
            $compras = 0;
            $ventas = 0;
            $devoluciones = 0;

            $cm = ComprasDetalleModel::join('compras', 'detalle_compras.compras_id', '=', 'compras.id')
                ->join('producto_sucursal', 'compras.sucursales_id', '=', 'producto_sucursal.id')
                ->where('detalle_compras.productos_id', '=', $producto->productos_id)
                ->where('compras.estados_cv_id', '=', 1)
                ->where('producto_sucursal.sucursales_id', '=', $producto->sucursales_id)
                ->get();



            foreach ($cm as $c) {
                $compras = $compras + $c->total;
            }


            $ventas = $ventas + VentasDetalleModel::join('producto_sucursal', 'detalle_venta.producto_sucursal_id', '=', 'producto_sucursal.id')
                ->join('productos', 'producto_sucursal.productos_id', '=', 'productos.id')
                ->join('ventas', 'detalle_venta.ventas_id', '=', 'ventas.id')
                ->where('productos.id', '=', $producto->productos_id)
                ->where('producto_sucursal.sucursales_id', '=', $producto->sucursales_id)
                ->where('ventas.estados_cv_id', '=', 4)
                ->sum('detalle_venta.total');

            $devoluciones = $devoluciones + DevolucionDetalleModel::join('devoluciones', 'devoluciones_detalle.devolucion_id', '=', 'devoluciones.id')
                ->where('devoluciones_detalle.producto_id', '=', $producto->productos_id)
                ->where('devoluciones.estado', '=', '1')
                ->where('devoluciones.sucursal_id', '=', $producto->sucursales_id)
                ->sum('devoluciones_detalle.total');

            $ganancia =  ($ventas - $compras - $devoluciones);

            $producto->compras = number_format($compras, 2, '.', '');
            $producto->ventas = number_format($ventas, 2, '.', '');
            $producto->devoluciones = number_format($devoluciones, 2, '.', '');
            $producto->ganancia = number_format($ganancia, 2, '.', '');
        }


        return view('livewire.reporte-ganancia');
    }
}
