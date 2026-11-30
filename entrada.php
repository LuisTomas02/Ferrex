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
$proveedores = $producto->proveedores();

$mensaje = $_SESSION['mensaje_entrada'] ?? '';
unset($_SESSION['mensaje_entrada']);

if(empty($_SESSION['csrf_entrada'])){
    $_SESSION['csrf_entrada'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar entrada - Ferrex</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/productos.css">
</head>

<body>

    <div class="formulario">

        <h2>Registrar entrada de mercancía</h2>

        <form action="controladores/entrada.php" method="POST">

            <input type="hidden" name="csrf"
                   value="<?= htmlspecialchars($_SESSION['csrf_entrada']) ?>">

            <div class="campos">

                <div>
                    <label>Producto</label>

                    <select name="id_producto" required>

                        <option value="">Seleccionar producto</option>

                        <?php foreach($productos as $p){ ?>

                            <option value="<?= $p['id_producto'] ?>">

                                <?= htmlspecialchars($p['nombre']) ?>
                                - Stock: <?= $p['stock'] ?>

                            </option>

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
                    <label>Proveedor</label>

                    <select name="id_proveedor">

                        <option value="">Seleccionar proveedor</option>

                        <?php foreach($proveedores as $p){ ?>

                            <option value="<?= $p['id_proveedor'] ?>">
                                <?= htmlspecialchars($p['nombre']) ?>
                            </option>

                        <?php } ?>

                    </select>
                </div>

                <div>
                    <label>Motivo de entrada</label>

                    <select name="motivo" required>
                        <option value="">Seleccionar motivo</option>
                        <option value="Compra">Compra</option>
                        <option value="Devolución">Devolución</option>
                        <option value="Inventario inicial">Inventario inicial</option>
                        <option value="Ajuste de inventario">Ajuste de inventario</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div style="grid-column: 1 / -1;">

                    <label>Observaciones</label>

                    <input type="text" name="observaciones"
                           maxlength="255"
                           placeholder="Información adicional (opcional)">

                </div>

            </div>

            <button class="guardar" type="submit">
                Registrar entrada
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