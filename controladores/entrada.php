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
    header('location: ../entrada.php');
    exit();
}

if(empty($_SESSION['csrf_entrada']) ||
    !is_string($_POST['csrf'] ?? null) ||
    !hash_equals($_SESSION['csrf_entrada'], $_POST['csrf'])){
    http_response_code(403);
    exit('Solicitud no válida');
}

require_once('../clases/movimiento.php');

$producto = filter_var($_POST['id_producto'] ?? '', FILTER_VALIDATE_INT);
$cantidad = filter_var($_POST['cantidad'] ?? '', FILTER_VALIDATE_INT);

$motivo = trim($_POST['motivo'] ?? '');
$observaciones = trim($_POST['observaciones'] ?? '');

$proveedor = $_POST['id_proveedor'] ?? '';
$proveedor = $proveedor == '' ? null :
             filter_var($proveedor, FILTER_VALIDATE_INT);

if($producto > 0 && $cantidad > 0
    && $cantidad <= 2147483647
    && ($proveedor === null || $proveedor > 0)
    && $motivo != ''
    && mb_strlen($motivo) <= 100
    && mb_strlen($observaciones) <= 255){

    $movimiento = new Movimiento();

    if($movimiento->registrarEntrada(
        $producto, $cantidad, $motivo,
        $observaciones, $proveedor
    )){

        $mensaje = "Entrada registrada correctamente";

    }else{

        $mensaje = "No se pudo registrar la entrada";
    }

}else{

    $mensaje = "Revisa los datos ingresados";
}

$_SESSION['mensaje_entrada'] = $mensaje;

header('location: ../entrada.php');
exit();