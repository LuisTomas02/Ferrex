<?php
session_start();

if(!isset($_SESSION['id_usuario'])){
    header('location: login.php');
    exit();
}

if(($_SESSION['rol'] ?? '') != 'administrador'){
    http_response_code(403);
    exit('No tienes permiso para acceder a esta página');
}

require_once('clases/producto.php');

$producto = new Producto();

$categorias = $producto->categorias();
$proveedores = $producto->proveedores();
$productos = $producto->listar();

$mensaje = $_SESSION['mensaje_producto'] ?? "";
unset($_SESSION['mensaje_producto']);

if(empty($_SESSION['csrf_productos'])){
    $_SESSION['csrf_productos'] = bin2hex(random_bytes(32));
}

$editando = null;

if(isset($_GET['editar'])){
    $id = filter_var($_GET['editar'], FILTER_VALIDATE_INT);

    if($id !== false && $id > 0){
        $editando = $producto->obtener($id);

        if(!$editando){
            $mensaje = "Producto no encontrado";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Productos - Ferrex</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/productos.css">
</head>

<body>

    <div class="formulario">

        <h2><?= $editando ? 'Editar producto' : 'Registrar producto' ?></h2>

        <form action="controladores/productos.php" method="POST">

            <input type="hidden" name="csrf"
                   value="<?= htmlspecialchars($_SESSION['csrf_productos']) ?>">

            <input type="hidden" name="id_producto"
                   value="<?= $editando['id_producto'] ?? 0 ?>">

            <div class="campos">

                <div>
                    <label>Código del producto</label>
                    <input type="text" name="codigo" maxlength="50"
                           value="<?= htmlspecialchars($editando['codigo'] ?? '') ?>">
                </div>

                <div>
                    <label>Nombre</label>
                    <input type="text" name="nombre" maxlength="100"
                           value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>"
                           required>
                </div>

                <div>
                    <label>Descripción</label>
                    <input type="text" name="descripcion" maxlength="150"
                           value="<?= htmlspecialchars($editando['descripcion'] ?? '') ?>">
                </div>

                <div>
                    <label>Stock mínimo</label>
                    <input type="number" name="stock_minimo" min="0"
                           value="<?= $editando['stock_minimo'] ?? 5 ?>"
                           required>
                </div>

                <div>
                    <label>Costo de compra</label>
                    <input type="number" name="costo" step="0.01" min="0"
                           value="<?= $editando['costo'] ?? '' ?>">
                </div>

                <div>
                    <label>Precio</label>
                    <input type="number" name="precio" step="0.01" min="0"
                           value="<?= $editando['precio'] ?? '' ?>"
                           required>
                </div>

                <div>
                    <label>Categoría</label>
                    <select name="id_categoria">

                        <option value="">Seleccionar categoría</option>

                        <?php foreach($categorias as $c){ ?>

                            <option value="<?= $c['id_categoria'] ?>"
                                <?= ($editando['id_categoria'] ?? '') == $c['id_categoria']
                                    ? 'selected' : '' ?>>

                                <?= htmlspecialchars($c['nombre']) ?>

                            </option>

                        <?php } ?>

                    </select>
                </div>

                <div>
                    <label>Proveedor</label>
                    <select name="id_proveedor">

                        <option value="">Seleccionar proveedor</option>

                        <?php foreach($proveedores as $p){ ?>

                            <option value="<?= $p['id_proveedor'] ?>"
                                <?= ($editando['id_proveedor'] ?? '') == $p['id_proveedor']
                                    ? 'selected' : '' ?>>

                                <?= htmlspecialchars($p['nombre']) ?>

                            </option>

                        <?php } ?>

                    </select>
                </div>

            </div>

            <button class="guardar" name="guardar">
                <?= $editando ? 'Guardar cambios' : 'Guardar producto' ?>
            </button>

            <?php if($editando){ ?>

                <a class="cancelar" href="productos.php">
                    Cancelar edición
                </a>

            <?php } ?>

        </form>

        <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>

        <a class="regresar" href="index.php">Regresar al menú</a>
        <a class="regresar" href="categorias.php">
    Administrar categorías
</a>

    </div>

    <div class="lista-productos">

        <h2>Productos registrados</h2>

        <input type="text" id="buscar" class="buscar-producto"
               placeholder="Buscar por nombre, código o categoría...">

        <div class="tabla-responsive">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th>Costo</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Mínimo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach($productos as $p){ ?>

                        <tr>
                            <td><?= $p['id_producto'] ?></td>
                            <td><?= htmlspecialchars($p['codigo'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= htmlspecialchars($p['categoria'] ?? 'Sin categoría') ?></td>
                            <td><?= htmlspecialchars($p['proveedor'] ?? 'Sin proveedor') ?></td>
                            <td><?= $p['costo'] ?? '-' ?></td>
                            <td><?= $p['precio'] ?></td>
                            <td><?= $p['stock'] ?></td>
                            <td><?= $p['stock_minimo'] ?></td>

                           <td>
    <div class="acciones">

        <a class="editar"
           href="productos.php?editar=<?= $p['id_producto'] ?>">
            Editar
        </a>

        <form action="controladores/productos.php" method="POST"
              onsubmit="return confirm('¿Deseas eliminar este producto?')">

            <input type="hidden" name="csrf"
                   value="<?= htmlspecialchars($_SESSION['csrf_productos']) ?>">

            <input type="hidden" name="id_producto"
                   value="<?= $p['id_producto'] ?>">

            <button class="eliminar" name="eliminar">
                Eliminar
            </button>

        </form>

    </div>
</td>
                        </tr>

                    <?php } ?>

                </tbody>
            </table>

        </div>

    </div>

    <script src="js/productos.js"></script>

</body>
</html>