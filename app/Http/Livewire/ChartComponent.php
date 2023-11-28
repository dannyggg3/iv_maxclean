<?php

namespace App\Http\Livewire;

use App\Models\ComprasDetalleModel;
use App\Models\VentasDetalleModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ChartComponent extends Component
{

    public function loadChartData()
    {

        $ventas = [];

        for ($i = 1; $i <= 12; $i++) {
            $ventasMes = VentasDetalleModel::join('ventas', 'detalle_venta.ventas_id', '=', 'ventas.id')
                ->select(DB::raw('sum(detalle_venta.total) as total'), DB::raw('MONTH(ventas.fecha) as mes'))
                ->where('ventas.estados_cv_id', '=', 4)
                ->whereYear('ventas.fecha', '=', date('Y'))
                ->whereMonth('ventas.fecha', '=', $i)
                ->groupBy(DB::raw('MONTH(ventas.fecha)'))
                ->get();

            if ($ventasMes->count() > 0) {
                $ventas[$i - 1] =  number_format($ventasMes[0]->total, 2, '.', '');
            } else {
                $ventas[$i - 1] = 0.00;
            }
        }

        $compras = [];
        for ($i = 1; $i <= 12; $i++) {
            $comprasMes = ComprasDetalleModel::join('compras', 'detalle_compras.compras_id', '=', 'compras.id')
                ->select(DB::raw('sum(detalle_compras.total) as total'), DB::raw('MONTH(compras.fecha) as mes'))
                ->where('compras.estados_cv_id', '=', 1)
                ->whereYear('compras.fecha', '=', date('Y'))
                ->whereMonth('compras.fecha', '=', $i)
                ->groupBy(DB::raw('MONTH(compras.fecha)'))
                ->get();



            if ($comprasMes->count() > 0) {



                $compras[$i - 1] =  number_format($comprasMes[0]->total, 2, '.', '');
            } else {
                $compras[$i - 1] = 0.00;
            }
        }

        // Aquí adaptas los datos al formato que necesites para el gráfico
        $labels = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        $dataCompra = $compras; // Asumiendo que esto representa el monto de compra
        $dataVendida = $ventas; // Asumiendo que esto representa la cantidad vendida

        $this->emit('chartData', [$labels, $dataCompra, $dataVendida]);
    }

    public function render()
    {
        return view('livewire.chart-component');
    }
}
