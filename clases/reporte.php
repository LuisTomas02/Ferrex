<?php
require_once(__DIR__ . '/Conexion.php');

class Reporte {

    private PDO $conexion;

    public function __construct(){
        $instancia = new Conexion();
        $this->conexion = $instancia->conectar();
    }

    public function listar(){

        $sql = "SELECT movimientos.*,
                productos.nombre AS producto,
                productos.codigo,
                proveedores.nombre AS proveedor
                FROM movimientos
                INNER JOIN productos
                ON movimientos.id_producto = productos.id_producto
                LEFT JOIN proveedores
                ON movimientos.id_proveedor = proveedores.id_proveedor
                ORDER BY movimientos.fecha DESC,
                         movimientos.id_movimiento DESC";

        return $this->conexion->query($sql)->fetchAll();
    }
}