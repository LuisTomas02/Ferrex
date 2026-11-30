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
$categorias = $producto->categorias();

$total = count($productos);
$disponibles = 0;
$bajos = 0;
$agotados = 0;

$buscar = $_GET['buscar'] ?? '';
$categoria = $_GET['categoria'] ?? '';
$estado = $_GET['estado'] ?? '';

$filtrados = [];

// Clasificar y filtrar productos
foreach($productos as $p){

    if($p['stock'] == 0){
        $p['estado'] = "Agotado";
        $agotados++;

    }elseif($p['stock'] <= $p['stock_minimo']){
        $p['estado'] = "Poco stock";
        $bajos++;

    }else{
        $p['estado'] = "Disponible";
        $disponibles++;
    }

    if($buscar != "" &&
        stripos($p['nombre'], $buscar) === false &&
        stripos($p['codigo'] ?? '', $buscar) === false){
        continue;
    }

    if($categoria != "" && $categoria != $p['id_categoria']){
        continue;
    }

    if($estado != "" && $estado != $p['estado']){
        continue;
    }

    $filtrados[] = $p;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inventario - Ferrex</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/productos.css">
    <link rel="stylesheet" href="css/inventario.css">
</head>

<body>

    <header class="encabezado-inventario">
        <h2>Inventario - Ferrex</h2>
        <a class="btn-cerrar" href="index.php">← Regresar al menú</a>
    </header>

    <main class="contenido-inventario">

        <div class="estadisticas">

            <div class="dato total">
                <h3>Total de productos</h3>
                <strong><?= $total ?></strong>
            </div>

            <div class="dato disponible">
                <h3>Disponibles</h3>
                <strong><?= $disponibles ?></strong>
            </div>

            <div class="dato bajo">
                <h3>Poco stock</h3>
                <strong><?= $bajos ?></strong>
            </div>

            <div class="dato agotado">
                <h3>Agotados</h3>
                <strong><?= $agotados ?></strong>
            </div>

        </div>

        <div class="lista-productos">

            <h2>Existencias de productos</h2>

            <form method="GET" class="filtros">

                <input type="text" name="buscar"
                       placeholder="Buscar nombre o código..."
                       value="<?= htmlspecialchars($buscar) ?>">

                <select name="categoria">

                    <option value="">Todas las categorías</option>

                    <?php foreach($categorias as $c){ ?>

                        <option value="<?= $c['id_categoria'] ?>"
                            <?= $categoria == $c['id_categoria'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($c['nombre']) ?>

                        </option>

                    <?php } ?>

                </select>

                <select name="estado">

                    <option value="">Todos los estados</option>

                    <option value="Disponible"
                        <?= $estado == 'Disponible' ? 'selected' : '' ?>>
                        Disponible
                    </option>

                    <option value="Poco stock"
                        <?= $estado == 'Poco stock' ? 'selected' : '' ?>>
                        Poco stock
                    </option>

                    <option value="Agotado"
                        <?= $estado == 'Agotado' ? 'selected' : '' ?>>
                        Agotado
                    </option>

                </select>

                <button type="submit" class="btn-filtrar">
                    Buscar
                </button>

                <a class="btn-limpiar" href="inventario.php">
                    Limpiar
                </a>

            </form>

            <p><?= count($filtrados) ?> productos encontrados</p>

            <div class="tabla-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Mínimo</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach($filtrados as $p){ ?>

                            <tr>
                                <td><?= htmlspecialchars($p['codigo'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($p['nombre']) ?></td>
                                <td><?= htmlspecialchars($p['categoria'] ?? 'Sin categoría') ?></td>
                                <td>$<?= $p['precio'] ?></td>
                                <td><?= $p['stock'] ?></td>
                                <td><?= $p['stock_minimo'] ?></td>

                                <td>
                                    <?php if($p['estado'] == "Agotado"){ ?>

                                        <span class="etiqueta-stock agotado">
                                            Agotado
                                        </span>

                                    <?php }elseif($p['estado'] == "Poco stock"){ ?>

                                        <span class="etiqueta-stock bajo">
                                            Poco stock
                                        </span>

                                    <?php }else{ ?>

                                        <span class="etiqueta-stock disponible">
                                            Disponible
                                        </span>

                                    <?php } ?>
                                </td>
                            </tr>

                        <?php } ?>

                        <?php if(count($filtrados) == 0){ ?>

                            <tr>
                                <td colspan="7">
                                    No se encontraron productos.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>
                </table>

            </div>

        </div>

    </main>

</body>
</html>