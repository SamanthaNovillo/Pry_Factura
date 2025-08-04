<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class FacturaController extends Controller

{
    public function index()
    {
        return view('factura');
    }

    public function calcular(Request $request)
    {
        $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'nombre_producto' => 'required|string|max:255',
            'cantidad' => 'required|numeric|min:1',
            'precio_unitario' => 'required|numeric|min:0',
            'iva' => 'nullable|numeric|min:0|max:100'
        ]);

        $nombreCliente = $request->input('nombre_cliente');
        $nombreProducto = $request->input('nombre_producto');
        $cantidad = $request->input('cantidad');
        $precioUnitario = $request->input('precio_unitario');
        $iva = $request->input('iva', 12);

        $subtotal = $cantidad * $precioUnitario;
        $montoIva = $subtotal * ($iva / 100);
        $total = $subtotal + $montoIva;

        return view('resultado', [
            'nombreCliente' => $nombreCliente,
            'nombreProducto' => $nombreProducto,
            'cantidad' => $cantidad,
            'precioUnitario' => $precioUnitario,
            'subtotal' => $subtotal,
            'iva' => $iva,
            'montoIva' => $montoIva,
            'total' => $total
        ]);
    }
}