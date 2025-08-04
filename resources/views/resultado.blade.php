<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="{{ asset('public/lib/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
</head>
<body>
    
    <div class="container mt-5">
        <h2 class="mb-4">Detalle de factura</h2>

        <div class="card">
            <div class="card-body">

                <p><strong>Cliente:</strong> {{ $nombreCliente}}</p>
                <p><strong>Producto:</strong> {{ $nombreProducto}}</p>
                <p><strong>Cantidad</strong> {{ $cantidad}}</p>
                <p><strong>Precio Unitario:</strong> ${{ number_format($precioUnitario, 2) }}</p>

                <hr>
                <p><strong>Subtotal:</strong> ${{ number_format($subtotal, 2) }}</p>
                <p><strong>IVA ({{ $iva }}%):</strong> ${{ number_format($montoIva, 2) }}</p>
                <p class="h4"><strong>Total a pagar:</strong> ${{ number_format($total, 2) }}</p>

                <a href="/factura" class="btn btn-primary mt-3">Volver al formulario</a>
            </div>    
        </div>
    </div>

    <script src="{{ asset('public/lib/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}">
    
    </script>


</body>
</html>