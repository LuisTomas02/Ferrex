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

require_once('../clases/Producto.php');
if(isset($_POST['eliminar'])){

    if(empty($_SESSION['csrf_productos']) ||
        !is_string($_POST['csrf'] ?? null) ||
        !hash_equals($_SESSION['csrf_productos'], $_POST['csrf'])){
        http_response_code(403);
        exit('Solicitud no válida');
    }

    $id = filter_var($_POST['id_producto'] ?? 0, FILTER_VALIDATE_INT);

    $mensaje = "No se pudo eliminar el producto";

    if($id !== false && $id > 0){

        try{
            $producto = new Producto();

            if($producto->eliminar($id)){
                $mensaje = "Producto eliminado correctamente";
            }else{
                $mensaje = "El producto tiene existencias, historial o no existe";
            }

        }catch(PDOException $e){
            $mensaje = "No se puede eliminar este producto";
        }
    }

    $_SESSION['mensaje_producto'] = $mensaje;

    header('location: ../productos.php');
    exit();
}
if(isset($_POST['guardar'])){

    if(empty($_SESSION['csrf_productos']) ||
        !is_string($_POST['csrf'] ?? null) ||
        !hash_equals($_SESSION['csrf_productos'], $_POST['csrf'])){
        http_response_code(403);
        exit('Solicitud no válida');
    }
    $id = filter_var($_POST['id_producto'] ?? 0, FILTER_VALIDATE_INT);
    $codigo = trim($_POST['codigo']);
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $costo = $_POST['costo'];
    $precio = $_POST['precio'];
    $minimo = $_POST['stock_minimo'];

    $categoria = $_POST['id_categoria'] ?: null;
    $proveedor = $_POST['id_proveedor'] ?: null;

    if($id !== false && $id >= 0
        && $nombre != "" && strlen($nombre) <= 100
        && strlen($codigo) <= 50
        && strlen($descripcion) <= 150
        && is_numeric($precio) && $precio >= 0
        && ($costo == "" || (is_numeric($costo) && $costo >= 0))
        && filter_var($minimo, FILTER_VALIDATE_INT) !== false
        && $minimo >= 0){

        $codigo = $codigo == "" ? null : $codigo;
        $costo = $costo == "" ? null : $costo;

        try{
            $producto = new Producto();

           $datos = [
    $codigo, $nombre, $descripcion,
    $costo, $precio, $minimo,
    $categoria, $proveedor
];

if($id > 0){

    if($producto->obtener($id)){
        $datos[] = $id;
        $producto->actualizar($datos);
        $mensaje = "Producto actualizado correctamente";
    }else{
        $mensaje = "Producto no encontrado";
    }

}else{

    $producto->registrar($datos);
    $mensaje = "Producto registrado correctamente";

}

        }catch(PDOException $e){

            if(($e->errorInfo[1] ?? 0) == 1062){
                $mensaje = "El código del producto ya existe";
            }else{
                $mensaje = "No se pudo registrar el producto";
            }
        }

    }else{
        $mensaje = "Revisa los datos del producto";
    }

    $_SESSION['mensaje_producto'] = $mensaje;
}

header('location: ../productos.php');
exit();