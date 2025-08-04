<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de factura</title>
    <link rel="stylesheet" href="{{ asset('public/lib/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css) }}">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Formulario de factura</h1>

        <form method="POST" action="/factura">
            @csrf

            <div class="mb-3">
                <label for="nombre_cliente" class="form-label">Nombre del Cliente</label>
                <input type="text" class="form-control" id="nombre_cliente" name="nombre_cliente" required>
            </div>

            <div class="mb-3">
                <label for="nombre_producto" class="form-label">Nombre del Productp</label>
                <input type="text" class="form-control" id="nombre_producto" name="nombre_producto" required>
            </div>

            <div class="mb-3">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input type="number" class="form-control" id="cantidad" name="cantidad" min="1" required>
            </div>
            
            <div class="mb-3">
                <label for="precio_unitario" class="form-label">Precio Unitario ($)</label>
                <input type="number" step="0.01" class="form-control" id="precio_unitario" name="precio_unitario" min="0" required>
            </div>

            <div class="mb-3">
                <label for="iva" class="form-label">Porcentaje de Iva (%)</label>
                <input type="number" class="form-control" id="iva" name="iva" min="0" max="100" required>

                <div class="form-text">Si no se especifica se usara el 12%</div>
            </div>

            <button type="submit" class="btn btn primary">Calcular la factura</button>
        </form>
    </div>

    <script src="{{ asset('lib/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}">
        </script>

</body>
</html>
      