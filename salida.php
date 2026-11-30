<?php
session_start();

if(!isset($_SESSION['id_usuario'])){
    header('location: login.php');
    exit();
}

if(!in_array($_SESSION['rol'] ?? '', ['administrador', 'empleado'])){
    http_response_code(403);
    exit('No tienes permiso');
}

require_once('clases/producto.php');

$producto = new Producto();
$productos = $producto->listar();

$mensaje = $_SESSION['mensaje_salida'] ?? '';
unset($_SESSION['mensaje_salida']);

if(empty($_SESSION['csrf_salida'])){
    $_SESSION['csrf_salida'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar salida - Ferrex</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/productos.css">
</head>

<body>

    <div class="formulario">

        <h2>Registrar salida de mercancía</h2>

        <form action="controladores/salida.php" method="POST">

            <input type="hidden" name="csrf"
                   value="<?= htmlspecialchars($_SESSION['csrf_salida']) ?>">

            <div class="campos">

                <div>
                    <label>Producto</label>

                    <select name="id_producto" required>

                        <option value="">Seleccionar producto</option>

                        <?php foreach($productos as $p){ ?>

                            <?php if($p['stock'] > 0){ ?>

                                <option value="<?= $p['id_producto'] ?>">

                                    <?= htmlspecialchars($p['nombre']) ?>
                                    - Stock: <?= $p['stock'] ?>

                                </option>

                            <?php } ?>

                        <?php } ?>

                    </select>
                </div>

                <div>
                    <label>Cantidad</label>

                    <input type="number" name="cantidad"
                           min="1" max="2147483647"
                           placeholder="Cantidad de productos" required>
                </div>

                <div>
                    <label>Motivo de salida</label>

                    <select name="motivo" required>

                        <option value="">Seleccionar motivo</option>
                        <option value="Venta">Venta</option>
                        <option value="Producto dañado">Producto dañado</option>
                        <option value="Devolución a proveedor">Devolución a proveedor</option>
                        <option value="Ajuste de inventario">Ajuste de inventario</option>
                        <option value="Otro">Otro</option>

                    </select>
                </div>

                <div>
                    <label>Observaciones</label>

                    <input type="text" name="observaciones"
                           maxlength="255"
                           placeholder="Información adicional (opcional)">
                </div>

            </div>

            <button class="guardar" type="submit">
                Registrar salida
            </button>

        </form>

        <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>

        <a class="regresar" href="inventario.php">
            Consultar inventario
        </a>

        <a class="regresar" href="index.php">
            ← Regresar al menú
        </a>

    </div>

</body>
</html>