
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


//si no esta registrado redireccionar a la pagina de login
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->to('/tablero');
    } else {
        return redirect()->to('/login');
    }
});

//rura controlador DE LIVEWIRE
Route::view('/categorias', 'livewire.secciones.categorias')->name('categorias');
Route::view('/clientes', 'livewire.secciones.clientes')->name('clientes');
Route::view('/proveedores', 'livewire.secciones.proveedores')->name('proveedores');
Route::view('/marcas', 'livewire.secciones.marcas')->name('marcas');
Route::view('/empresa', 'livewire.secciones.empresa')->name('empresa');
Route::view('/sucursales', 'livewire.secciones.sucursales')->name('sucursales');
Route::view('/unidad', 'livewire.secciones.unidades')->name('unidades');
Route::view('/nuevo-producto', 'livewire.secciones.nuevo-producto')->name('nuevo-producto');
Route::view('/lista-producto', 'livewire.secciones.lista-producto')->name('lista-producto');
Route::view('/nueva-compra', 'livewire.secciones.nueva-compra')->name('nueva-compra');
Route::view('/lista-compras', 'livewire.secciones.lista-compras')->name('lista-compras');
Route::view('/nueva-venta', 'livewire.secciones.nueva-venta')->name('nueva-venta');
Route::view('/lista-ventas', 'livewire.secciones.lista-ventas')->name('lista-ventas');
Route::view('/tablero', 'livewire.secciones.tablero')->name('tablero');
Route::view('/recibo', 'livewire.secciones.recibo')->name('recibo');
Route::view('/reporte-productos', 'livewire.secciones.reporte-productos')->name('reporte-productos');
Route::view('/reporte-stock-alerta', 'livewire.secciones.reporte-stock-alerta')->name('reporte-stock-alerta');
Route::view('/reporte-mas-vendido', 'livewire.secciones.reporte-mas-vendido')->name('reporte-mas-vendido');
Route::view('/reporte-ganancia', 'livewire.secciones.reporte-ganancia')->name('reporte-ganancia');
Route::view('/nueva-devolucion-compra', 'livewire.secciones.nueva-devolucion-compra')->name('nueva-devolucion-compra');
Route::view('/lista-devoluciones-compras', 'livewire.secciones.lista-devolucion-compra')->name('lista-devolucion-compra');
Route::view('/usuarios', 'livewire.secciones.usuarios')->name('usuarios');
Route::view('/nueva-devolucion', 'livewire.secciones.nueva-devolucion')->name('nueva-devolucion');
Route::view('/lista-devoluciones', 'livewire.secciones.lista-devoluciones')->name('lista-devoluciones');
Route::view('/nuevo-ajuste', 'livewire.secciones.nuevo-ajuste')->name('nuevo-ajuste');
Route::view('/lista-ajustes', 'livewire.secciones.lista-ajustes')->name('lista-ajustes');
Route::view('login', 'livewire.home');
