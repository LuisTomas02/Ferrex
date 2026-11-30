<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

if(!isset($_SESSION['id_usuario'])){
    header('location: login.php');
    exit();
}

if(($_SESSION['rol'] ?? '') != 'administrador'){
    http_response_code(403);
    exit('No tienes permiso para acceder a esta página');
}

require_once('clases/categoria.php');

$categoria = new Categoria();
$categorias = $categoria->listar();

$mensaje = $_SESSION['mensaje_categoria'] ?? "";
unset($_SESSION['mensaje_categoria']);

if(empty($_SESSION['csrf_categorias'])){
    $_SESSION['csrf_categorias'] = bin2hex(random_bytes(32));
}

$editando = null;

if(isset($_GET['editar'])){
    $id = filter_var($_GET['editar'], FILTER_VALIDATE_INT);

    if($id !== false && $id > 0){
        $editando = $categoria->obtener($id);
    }

    if(!$editando){
        $mensaje = "Categoría no encontrada";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Categorías - Ferrex</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/productos.css">
</head>

<body>

    <div class="formulario" style="max-width: 500px; width: 95%;">

        <h2><?= $editando ? 'Editar categoría' : 'Registrar categoría' ?></h2>

        <form action="controladores/categorias.php" method="POST">

            <input type="hidden" name="csrf"
                   value="<?= htmlspecialchars($_SESSION['csrf_categorias']) ?>">

            <input type="hidden" name="id_categoria"
                   value="<?= $editando['id_categoria'] ?? 0 ?>">

            <label for="nombre">Nombre de la categoría</label>

            <input type="text" name="nombre" id="nombre"
                   maxlength="50"
                   placeholder="Ej. Herramientas"
                   value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>"
                   required>

            <button class="guardar" name="guardar">
                <?= $editando ? 'Guardar cambios' : 'Guardar categoría' ?>
            </button>

            <?php if($editando){ ?>

                <a class="cancelar" href="categorias.php">
                    Cancelar edición
                </a>

            <?php } ?>

        </form>

        <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>

        <a class="regresar" href="productos.php">
            Regresar a productos
        </a>

    </div>

    <div class="lista-productos" style="max-width: 800px;">

        <h2>Categorías registradas</h2>

        <input type="text" id="buscar" class="buscar-producto"
               placeholder="Buscar categoría...">

        <div class="tabla-responsive">

            <table style="min-width: 400px;">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach($categorias as $c){ ?>

                        <tr>
                            <td><?= $c['id_categoria'] ?></td>

                            <td><?= htmlspecialchars($c['nombre']) ?></td>

                            <td>
                                <div class="acciones">

                                    <a class="editar"
                                       href="categorias.php?editar=<?= $c['id_categoria'] ?>">
                                        Editar
                                    </a>

                                    <form action="controladores/categorias.php"
                                          method="POST"
                                          onsubmit="return confirm('¿Deseas eliminar esta categoría?')">

                                        <input type="hidden" name="csrf"
                                               value="<?= htmlspecialchars($_SESSION['csrf_categorias']) ?>">

                                        <input type="hidden" name="id_categoria"
                                               value="<?= $c['id_categoria'] ?>">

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