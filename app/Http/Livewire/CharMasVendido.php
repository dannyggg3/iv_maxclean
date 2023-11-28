<?php

namespace App\Http\Livewire;

use App\Models\ProductosModel;
use App\Models\VentasDetalleModel;
use Livewire\Component;

class CharMasVendido extends Component
{


    public $productos;
    public function loadChartData()
    {


        $this->productos = ProductosModel::join('producto_sucursal', 'productos.id', '=', 'producto_sucursal.productos_id')
            ->join('sucursales', 'producto_sucursal.sucursales_id', '=', 'sucursales.id')->get();

        $label = [];
        $ventas = [];

        foreach ($this->productos as $key => $value) {
            $ventas = VentasDetalleModel::join('ventas', 'detalle_venta.ventas_id', '=', 'ventas.id')
                ->join('producto_sucursal', 'detalle_venta.producto_sucursal_id', '=', 'producto_sucursal.id')
                ->join('productos', 'producto_sucursal.productos_id', '=', 'productos.id')
                ->where('ventas.estados_cv_id', '=', 4)
                ->where('ventas.sucursales_id', '=', $value->sucursales_id)
                ->where('producto_sucursal.productos_id', '=', $value->productos_id)
                ->sum('detalle_venta.cantidad');

            $this->productos[$key]->ventas = $ventas ? $ventas : 0;
        }

        //ordenar de mayor a menor
        $this->productos = $this->productos->sortByDesc('ventas');

        //limitar a 5
        $this->productos = $this->productos->take(5);

        foreach ($this->productos as $key => $value) {
            $label[] = $value->nombre;
            $dataVendida[] = $value->ventas;
        }

        $this->emit('chartDataCantidad', [$label, $dataVendida]);
    }

    public function render()
    {
        return view('livewire.char-mas-vendido');
    }
}
