<div class="container-fluid">
    <div class="row">

        <div class="col-xl-6 active-p">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive active-projects shorting">

                        <div class="tbl-caption">
                            <h4 class="heading mb-0">Productos más vendidos</h4>
                        </div>
                        <table id="informe-productos" class="table ItemsCheckboxSec">
                            <thead>
                                <tr>
                                    <th>Codigo</th>
                                    <th>Producto</th>
                                    <th>Sucursal</th>
                                    <th>Cantidad Vendida</th>

                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($productos as $producto)
                                    <tr>
                                        <td>
                                            {{ $producto->codigo }}
                                        </td>
                                        <td> {{ $producto->nombre }}</td>
                                        <td>
                                            {{ $producto->local }}
                                        </td>
                                        <td>
                                            {{ $producto->ventas }}
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
