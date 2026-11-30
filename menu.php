<?php
if(session_status() !== PHP_SESSION_ACTIVE){
    session_start();
}

if(!isset($_SESSION['id_usuario'])){
    header('location: login.php');
    exit();
}

require_once(__DIR__ . '/clases/Conexion.php');

$instancia = new Conexion();
$conexion = $instancia->conectar();

$administrador = ($_SESSION['rol'] ?? '') == 'administrador';

// Últimos movimientos
$movimientos = $conexion->query(
    "SELECT movimientos.fecha, movimientos.tipo,
            productos.nombre, movimientos.cantidad
     FROM movimientos
     INNER JOIN productos
     ON movimientos.id_producto = productos.id_producto
     ORDER BY movimientos.fecha DESC
     LIMIT 5"
)->fetchAll();

// Productos con poco stock
$poco_stock = $conexion->query(
    "SELECT nombre, stock, stock_minimo
     FROM productos
     WHERE stock <= stock_minimo
     ORDER BY stock ASC
     LIMIT 5"
)->fetchAll();

// Cantidad de alertas
$alertas = $conexion->query(
    "SELECT COUNT(*) FROM productos
     WHERE stock <= stock_minimo"
)->fetchColumn();

// Opciones del menú
$opciones = [
    ['Inventario', 'Consultar existencias', 'inventario.php', 'inventario', '▤'],
    ['Registrar entrada', 'Ingreso de mercancía', 'entrada.php', 'entrada', '📥'],
    ['Registrar salida', 'Salida de mercancía', 'salida.php', 'salida', '📤'],
    ['Proveedores', 'Gestión de contactos', 'proveedores.php', 'proveedores', '♙'],
    ['Productos', 'Administrar catálogo', 'productos.php', 'productos', '⬡'],
    ['Reportes', 'Movimientos y existencias', 'reportes.php', 'reportes', '▥']
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ferrex - Menú principal</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/menu.css">
</head>

<body class="menu-body">

    <header class="encabezado">

        <div class="logo">
            <img src="img/Ferrex.jpeg" alt="Logo Ferrex">
        </div>

        <div class="buscador">
            <input type="text" id="buscar-menu"
                   placeholder="Buscar módulo..."
                   aria-label="Buscar módulo">
            <span>Ctrl + K</span>
        </div>

        <div class="acciones-menu">

            <div class="usuario-menu">
                <strong>
                    <?= htmlspecialchars($_SESSION['nombre_usuario'] ?? '') ?>
                </strong>

                <small>
                    <?= htmlspecialchars(ucfirst($_SESSION['rol'] ?? '')) ?>
                </small>
            </div>

            <!-- Notificaciones -->
            <details class="desplegable">

                <summary title="Notificaciones">
                    🔔
                    <?php if($alertas > 0){ ?>
                        <span class="contador"><?= $alertas ?></span>
                    <?php } ?>
                </summary>

                <div class="ventana-menu">

                    <h3>Notificaciones</h3>

                    <?php if(empty($poco_stock)){ ?>

                        <p>No tienes alertas pendientes.</p>

                    <?php } ?>

                    <?php foreach($poco_stock as $p){ ?>

                        <div class="aviso">
                            <strong><?= htmlspecialchars($p['nombre']) ?></strong>
                            <p>
                                Stock: <?= $p['stock'] ?> |
                                Mínimo: <?= $p['stock_minimo'] ?>
                            </p>
                        </div>

                    <?php } ?>

                    <a href="inventario.php">Ver inventario</a>

                </div>

            </details>

            <!-- Configuración -->
            <details class="desplegable">

                <summary title="Configuración">⚙️</summary>

                <div class="ventana-menu">

                    <h3>Configuración</h3>

                    <?php if($administrador){ ?>

                        <a href="categorias.php">Administrar categorías</a>
                        <a href="productos.php">Administrar productos</a>
                        <a href="proveedores.php">Administrar proveedores</a>

                    <?php }else{ ?>

                        <p>Cuenta de empleado</p>
                        <a href="inventario.php">Consultar inventario</a>

                    <?php } ?>

                    <a href="controladores/cerrar_sesion.php">
                        Cerrar sesión
                    </a>

                </div>

            </details>

            <a class="btn-cerrar"
               href="controladores/cerrar_sesion.php">
                Cerrar sesión
            </a>

        </div>

    </header>

    <main>

        <h2>¿Qué vas a hacer hoy?</h2>

        <p class="bienvenida">
            Bienvenido al sistema de inventario Ferrex
        </p>

        <div class="opciones">

            <?php foreach($opciones as $o){ ?>

                <?php
                if(!$administrador &&
                    in_array($o[3], ['productos', 'proveedores'])){
                    continue;
                }

                $disponible = is_file(__DIR__ . '/' . $o[2]);
                ?>

                <a class="tarjeta <?= $o[3] ?>"
                   <?php if($disponible){ ?>
                       href="<?= $o[2] ?>"
                   <?php }else{ ?>
                       aria-disabled="true"
                   <?php } ?>
                   data-modulo>

                    <div class="icono"><?= $o[4] ?></div>

                    <h3><?= $o[0] ?></h3>

                    <p><?= $o[1] ?></p>

                    <?php if(!$disponible){ ?>
                        <small>En desarrollo</small>
                    <?php } ?>

                </a>

            <?php } ?>

        </div>

        <p id="sin-resultados" hidden>
            No se encontraron módulos.
        </p>

        <div class="panel">

            <section>

                <h3>◷ Últimos movimientos</h3>

                <div class="tabla-menu">
                    <table>
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Producto</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach($movimientos as $m){ ?>

                                <?php $entrada = $m['tipo'] == 'Entrada'; ?>

                                <tr>
                                    <td>
                                        <?= date('d/m/Y', strtotime($m['fecha'])) ?>
                                    </td>

                                    <td>
                                        <span class="etiqueta <?= $entrada ? 'entrada-t' : 'salida-t' ?>">
                                            <?= htmlspecialchars($m['tipo']) ?>
                                        </span>
                                    </td>

                                    <td><?= htmlspecialchars($m['nombre']) ?></td>

                                    <td class="<?= $entrada ? 'positivo' : 'negativo' ?>">
                                        <?= $entrada ? '+' : '-' ?>
                                        <?= $m['cantidad'] ?>
                                    </td>
                                </tr>

                            <?php } ?>

                            <?php if(empty($movimientos)){ ?>
                                <tr>
                                    <td colspan="4">No hay movimientos registrados.</td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                </div>

            </section>

            <section>

                <h3>⚠ Productos con poco stock</h3>

                <div class="tabla-menu">
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Stock</th>
                                <th>Mínimo</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach($poco_stock as $p){ ?>

                                <tr>
                                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                                    <td class="negativo"><?= $p['stock'] ?></td>
                                    <td><?= $p['stock_minimo'] ?></td>
                                </tr>

                            <?php } ?>

                            <?php if(empty($poco_stock)){ ?>
                                <tr>
                                    <td colspan="3">No hay productos con poco stock.</td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                </div>

            </section>

        </div>

    </main>

    <footer>
        Ferrex · Sistema de control de inventario
    </footer>

    <script src="js/menu.js"></script>

</body>
</html>