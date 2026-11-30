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
    header('location: ../categorias.php');
    exit();
}

if(empty($_SESSION['csrf_categorias']) ||
    !is_string($_POST['csrf'] ?? null) ||
    !hash_equals($_SESSION['csrf_categorias'], $_POST['csrf'])){
    http_response_code(403);
    exit('Solicitud no válida');
}

require_once(__DIR__ . '/../clases/categoria.php');

$categoria = new Categoria();

$id = filter_var(
    $_POST['id_categoria'] ?? 0,
    FILTER_VALIDATE_INT
);

$mensaje = "Revisa los datos de la categoría";

try{

    if(isset($_POST['guardar'])){

        $nombre = is_string($_POST['nombre'] ?? null)
            ? trim($_POST['nombre']) : '';

        if($nombre != "" && mb_strlen($nombre) <= 50
            && $id !== false && $id >= 0){

            if($categoria->existe($nombre, $id)){

                $mensaje = "Esta categoría ya existe";

            }elseif($id > 0){

                if($categoria->obtener($id)){
                    $categoria->actualizar($nombre, $id);
                    $mensaje = "Categoría actualizada correctamente";
                }else{
                    $mensaje = "Categoría no encontrada";
                }

            }else{

                $categoria->registrar($nombre);
                $mensaje = "Categoría registrada correctamente";
            }
        }

    }elseif(isset($_POST['eliminar'])){

        if($id !== false && $id > 0){

            if($categoria->eliminar($id)){
                $mensaje = "Categoría eliminada correctamente";
            }else{
                $mensaje = "La categoría tiene productos asociados o no existe";
            }
        }
    }

}catch(PDOException $e){
    $mensaje = "No se pudo realizar la operación";
}

$_SESSION['mensaje_categoria'] = $mensaje;

header('location: ../categorias.php');
exit();