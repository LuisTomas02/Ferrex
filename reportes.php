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

require_once('clases/reporte.php');

$reporte = new Reporte();
$movimientos = $reporte->listar();

$buscar = is_string($_GET['buscar'] ?? null) ? trim($_GET['buscar']) : '';
$tipo = is_string($_GET['tipo'] ?? null) ? $_GET['tipo'] : '';
$desde = is_string($_GET['desde'] ?? null) ? $_GET['desde'] : '';
$hasta = is_string($_GET['hasta'] ?? null) ? $_GET['hasta'] : '';

$entradas = 0;
$salidas = 0;
$filtrados = [];
$mensaje = "";

function fechaValida($fecha){
    if($fecha == ""){
        return true;
    }

    $tiempo = strtotime($fecha);

    return $tiempo !== false && date('Y-m-d', $tiempo) == $fecha;
}

if(!fechaValida($desde) || !fechaValida($hasta)){
    $mensaje = "Ingresa fechas válidas";
}

if($desde != "" && $hasta != "" && $desde > $hasta){
    $mensaje = "La fecha inicial no puede ser mayor a la final";
}

// Filtrar movimientos
if($mensaje == ""){

    foreach($movimientos as $m){

        $fecha = substr($m['fecha'], 0, 10);

        if($buscar != "" &&
            stripos($m['producto'], $buscar) === false &&
            stripos($m['codigo'] ?? '', $buscar) === false){
            continue;
        }

        if($tipo != "" && $tipo != $m['tipo']){
            continue;
        }

        if($desde != "" && $fecha < $desde){
            continue;
        }

        if($hasta != "" && $fecha > $hasta){
            continue;
        }

        $filtrados[] = $m;

        if($m['tipo'] == "Entrada"){
            $entradas += $m['cantidad'];
        }else{
            $salidas += $m['cantidad'];
        }
    }
}

$total = count($filtrados);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reportes - Ferrex</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/productos.css">
    <link rel="stylesheet" href="css/inventario.css">
</head>

<body>

    <header class="encabezado-inventario">

        <h2>Reportes de inventario</h2>

        <a class="btn-cerrar" href="index.php">
            ← Regresar al menú
        </a>

    </header>

    <main class="contenido-inventario">

        <div class="estadisticas"
             style="grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));">

            <div class="dato total">
                <h3>Movimientos</h3>
                <strong><?= $total ?></strong>
            </div>

            <div class="dato disponible">
                <h3>Unidades ingresadas</h3>
                <strong><?= $entradas ?></strong>
            </div>

            <div class="dato agotado">
                <h3>Unidades retiradas</h3>
                <strong><?= $salidas ?></strong>
            </div>

        </div>

        <div class="formulario">

            <h2>Filtrar movimientos</h2>

            <form method="GET">

                <div class="campos">

                    <div>
                        <label>Producto</label>

                        <input type="text" name="buscar"
                               placeholder="Nombre o código..."
                               value="<?= htmlspecialchars($buscar) ?>">
                    </div>

                    <div>
                        <label>Tipo de movimiento</label>

                        <select name="tipo">

                            <option value="">Todos los movimientos</option>

                            <option value="Entrada"
                                <?= $tipo == 'Entrada' ? 'selected' : '' ?>>
                                Entrada
                            </option>

                            <option value="Salida"
                                <?= $tipo == 'Salida' ? 'selected' : '' ?>>
                                Salida
                            </option>

                        </select>
                    </div>

                    <div>
                        <label>Desde</label>

                        <input type="date" name="desde"
                               value="<?= htmlspecialchars($desde) ?>">
                    </div>

                    <div>
                        <label>Hasta</label>

                        <input type="date" name="hasta"
                               value="<?= htmlspecialchars($hasta) ?>">
                    </div>

                </div>

                <button class="guardar" type="submit">
                    Buscar movimientos
                </button>

                <a class="cancelar" href="reportes.php">
                    Limpiar filtros
                </a>

            </form>

            <p class="mensaje">
                <?= htmlspecialchars($mensaje) ?>
            </p>

        </div>

        <div class="lista-productos">

            <h2>Historial de movimientos</h2>

            <p><?= $total ?> movimientos encontrados</p>

            <div class="tabla-responsive">

                <table style="min-width: 1050px;">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Producto</th>
                            <th>Tipo</th>
                            <th>Cantidad</th>
                            <th>Motivo</th>
                            <th>Proveedor</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach($filtrados as $m){ ?>

                            <tr>

                                <td><?= $m['id_movimiento'] ?></td>

                                <td>
                                    <?= date('d/m/Y H:i', strtotime($m['fecha'])) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($m['producto']) ?>
                                </td>

                                <td>

                                    <?php if($m['tipo'] == "Entrada"){ ?>

                                        <span class="etiqueta-stock disponible">
                                            Entrada
                                        </span>

                                    <?php }else{ ?>

                                        <span class="etiqueta-stock agotado">
                                            Salida
                                        </span>

                                    <?php } ?>

                                </td>

                                <td class="<?= $m['tipo'] == 'Entrada' ? 'positivo' : 'negativo' ?>">

                                    <?= $m['tipo'] == 'Entrada' ? '+' : '-' ?>
                                    <?= $m['cantidad'] ?>

                                </td>

                                <td>
                                    <?= htmlspecialchars($m['motivo'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($m['proveedor'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($m['observaciones'] ?? '-') ?>
                                </td>

                            </tr>

                        <?php } ?>

                        <?php if($total == 0){ ?>

                            <tr>
                                <td colspan="8">
                                    No se encontraron movimientos.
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