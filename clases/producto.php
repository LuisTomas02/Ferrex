<?php
require_once(__DIR__ . '/Conexion.php');

class Producto {

    private PDO $conexion;

    public function __construct(){
        $instancia = new Conexion();
        $this->conexion = $instancia->conectar();
        $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function categorias(){
        return $this->conexion->query(
            "SELECT * FROM categorias ORDER BY nombre"
        )->fetchAll();
    }

    public function proveedores(){
        return $this->conexion->query(
            "SELECT * FROM proveedores ORDER BY nombre"
        )->fetchAll();
    }

    public function listar(){
        $sql = "SELECT productos.*,
                categorias.nombre AS categoria,
                proveedores.nombre AS proveedor
                FROM productos
                LEFT JOIN categorias
                ON productos.id_categoria = categorias.id_categoria
                LEFT JOIN proveedores
                ON productos.id_proveedor = proveedores.id_proveedor
                ORDER BY productos.id_producto DESC";

        return $this->conexion->query($sql)->fetchAll();
    }

    public function registrar($datos){
        $sql = "INSERT INTO productos
                (codigo, nombre, descripcion, costo, precio,
                stock, stock_minimo, id_categoria, id_proveedor)
                VALUES (?, ?, ?, ?, ?, 0, ?, ?, ?)";

        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute($datos);
    }
    public function obtener($id){
    $sql = "SELECT * FROM productos WHERE id_producto = ?";
    $consulta = $this->conexion->prepare($sql);
    $consulta->execute([$id]);

    return $consulta->fetch();
}

public function actualizar($datos){
    $sql = "UPDATE productos SET
            codigo = ?,
            nombre = ?,
            descripcion = ?,
            costo = ?,
            precio = ?,
            stock_minimo = ?,
            id_categoria = ?,
            id_proveedor = ?
            WHERE id_producto = ?";

    $consulta = $this->conexion->prepare($sql);
    return $consulta->execute($datos);
}
public function eliminar($id){
    $sql = "DELETE FROM productos
            WHERE id_producto = ?
            AND stock = 0
            AND NOT EXISTS (
                SELECT 1 FROM movimientos
                WHERE movimientos.id_producto = productos.id_producto
            )
            AND NOT EXISTS (
                SELECT 1 FROM detalle_ventas
                WHERE detalle_ventas.id_producto = productos.id_producto
            )";

    $consulta = $this->conexion->prepare($sql);
    $consulta->execute([$id]);

    return $consulta->rowCount() > 0;
}
}