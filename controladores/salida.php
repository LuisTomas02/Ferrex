<?php
session_start();

if(!isset($_SESSION['id_usuario'])){
    header('location: ../login.php');
    exit();
}

if(!in_array($_SESSION['rol'] ?? '', ['administrador', 'empleado'])){
    http_response_code(403);
    exit('No tienes permiso');
}

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('location: ../salida.php');
    exit();
}

if(empty($_SESSION['csrf_salida']) ||
    !is_string($_POST['csrf'] ?? null) ||
    !hash_equals($_SESSION['csrf_salida'], $_POST['csrf'])){
    http_response_code(403);
    exit('Solicitud no válida');
}

require_once('../clases/movimiento.php');

$producto = filter_var($_POST['id_producto'] ?? '', FILTER_VALIDATE_INT);
$cantidad = filter_var($_POST['cantidad'] ?? '', FILTER_VALIDATE_INT);

$motivo = is_string($_POST['motivo'] ?? null)
    ? trim($_POST['motivo']) : '';

$observaciones = is_string($_POST['observaciones'] ?? null)
    ? trim($_POST['observaciones']) : '';

if($producto > 0 && $cantidad > 0
    && $cantidad <= 2147483647
    && $motivo != ""
    && mb_strlen($motivo) <= 100
    && mb_strlen($observaciones) <= 255){

    $movimiento = new Movimiento();

    if($movimiento->registrarSalida(
        $producto, $cantidad, $motivo, $observaciones
    )){

        $mensaje = "Salida registrada correctamente";

    }else{

        $mensaje = "Stock insuficiente o no se pudo registrar la salida";
    }

}else{

    $mensaje = "Revisa los datos ingresados";
}

$_SESSION['mensaje_salida'] = $mensaje;

header('location: ../salida.php');
exit();