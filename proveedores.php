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

require_once('clases/proveedor.php');

$proveedor = new Proveedor();
$proveedores = $proveedor->listar();

$mensaje = $_SESSION['mensaje_proveedor'] ?? "";
unset($_SESSION['mensaje_proveedor']);

if(empty($_SESSION['csrf_proveedores'])){
    $_SESSION['csrf_proveedores'] = bin2hex(random_bytes(32));
}

$editando = null;

if(isset($_GET['editar'])){
    $id = filter_var($_GET['editar'], FILTER_VALIDATE_INT);

    if($id !== false && $id > 0){
        $editando = $proveedor->obtener($id);
    }

    if(!$editando){
        $mensaje = "Proveedor no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Proveedores - Ferrex</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/productos.css">
</head>

<body>

    <div class="formulario">

        <h2><?= $editando ? 'Editar proveedor' : 'Registrar proveedor' ?></h2>

        <form action="controladores/proveedores.php" method="POST">

            <input type="hidden" name="csrf"
                   value="<?= htmlspecialchars($_SESSION['csrf_proveedores']) ?>">

            <input type="hidden" name="id_proveedor"
                   value="<?= $editando['id_proveedor'] ?? 0 ?>">

            <div class="campos">

                <div>
                    <label>Nombre del proveedor</label>
                    <input type="text" name="nombre" maxlength="100"
                           value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>"
                           required>
                </div>

                <div>
                    <label>Teléfono</label>
                    <input type="tel" name="telefono" maxlength="15"
                           value="<?= htmlspecialchars($editando['telefono'] ?? '') ?>">
                </div>

                <div>
                    <label>Correo electrónico</label>
                    <input type="email" name="correo" maxlength="100"
                           value="<?= htmlspecialchars($editando['correo'] ?? '') ?>">
                </div>

                <div>
                    <label>Dirección</label>
                    <input type="text" name="direccion" maxlength="150"
                           value="<?= htmlspecialchars($editando['direccion'] ?? '') ?>">
                </div>

            </div>

            <button class="guardar" name="guardar">
                <?= $editando ? 'Guardar cambios' : 'Guardar proveedor' ?>
            </button>

            <?php if($editando){ ?>

                <a class="cancelar" href="proveedores.php">
                    Cancelar edición
                </a>

            <?php } ?>

        </form>

        <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>

        <a class="regresar" href="index.php">Regresar al menú</a>

    </div>

    <div class="lista-productos">

        <h2>Proveedores registrados</h2>

        <input type="text" id="buscar" class="buscar-producto"
               placeholder="Buscar proveedor...">

        <div class="tabla-responsive">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Dirección</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach($proveedores as $p){ ?>

                        <tr>
                            <td><?= $p['id_proveedor'] ?></td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= htmlspecialchars($p['telefono'] ?? '') ?></td>
                            <td><?= htmlspecialchars($p['correo'] ?? '') ?></td>
                            <td><?= htmlspecialchars($p['direccion'] ?? '') ?></td>

                            <td>
                                <div class="acciones">

                                    <a class="editar"
                                       href="proveedores.php?editar=<?= $p['id_proveedor'] ?>">
                                        Editar
                                    </a>

                                    <form action="controladores/proveedores.php"
                                          method="POST"
                                          onsubmit="return confirm('¿Deseas eliminar este proveedor?')">

                                        <input type="hidden" name="csrf"
                                               value="<?= htmlspecialchars($_SESSION['csrf_proveedores']) ?>">

                                        <input type="hidden" name="id_proveedor"
                                               value="<?= $p['id_proveedor'] ?>">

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