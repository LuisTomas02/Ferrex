<?php
session_start();

if(!isset($_SESSION['id_usuario'])){
    header('location: ../login.php');
    exit();
}

if(($_SESSION['rol'] ?? '') != 'administrador'){
    http_response_code(403);
    exit('No tienes permiso');
}

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('location: ../proveedores.php');
    exit();
}

if(empty($_SESSION['csrf_proveedores']) ||
    !is_string($_POST['csrf'] ?? null) ||
    !hash_equals($_SESSION['csrf_proveedores'], $_POST['csrf'])){
    http_response_code(403);
    exit('Solicitud no válida');
}

require_once(__DIR__ . '/../clases/proveedor.php');

$proveedor = new Proveedor();

$id = filter_var($_POST['id_proveedor'] ?? 0, FILTER_VALIDATE_INT);

$mensaje = "Revisa los datos del proveedor";

try{

    if(isset($_POST['guardar'])){

        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $telefono = trim((string)($_POST['telefono'] ?? ''));
        $correo = trim((string)($_POST['correo'] ?? ''));
        $direccion = trim((string)($_POST['direccion'] ?? ''));

        if($nombre != "" && mb_strlen($nombre) <= 100
            && mb_strlen($telefono) <= 15
            && mb_strlen($correo) <= 100
            && mb_strlen($direccion) <= 150
            && ($telefono == "" || preg_match('/^[0-9+() -]+$/', $telefono))
            && ($correo == "" || filter_var($correo, FILTER_VALIDATE_EMAIL))
            && $id !== false && $id >= 0){

            $datos = [
                $nombre,
                $telefono,
                $correo,
                $direccion
            ];

            if($id > 0){

                if($proveedor->obtener($id)){
                    $datos[] = $id;
                    $proveedor->actualizar($datos);
                    $mensaje = "Proveedor actualizado correctamente";
                }else{
                    $mensaje = "Proveedor no encontrado";
                }

            }else{

                $proveedor->registrar($datos);
                $mensaje = "Proveedor registrado correctamente";

            }
        }

    }elseif(isset($_POST['eliminar'])){

        if($id !== false && $id > 0){

            if($proveedor->eliminar($id)){
                $mensaje = "Proveedor eliminado correctamente";
            }else{
                $mensaje = "El proveedor tiene registros asociados o no existe";
            }
        }
    }

}catch(PDOException $e){
    $mensaje = "No se pudo realizar la operación";
}

$_SESSION['mensaje_proveedor'] = $mensaje;

header('location: ../proveedores.php');
exit();