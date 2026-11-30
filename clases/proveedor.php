<?php
require_once(__DIR__ . '/Conexion.php');

class Proveedor {

    private PDO $conexion;

    public function __construct(){
        $instancia = new Conexion();
        $this->conexion = $instancia->conectar();
        $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function listar(){
        return $this->conexion->query(
            "SELECT * FROM proveedores ORDER BY nombre"
        )->fetchAll();
    }

    public function obtener($id){
        $sql = "SELECT * FROM proveedores WHERE id_proveedor = ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->fetch();
    }

    public function registrar($datos){
        $sql = "INSERT INTO proveedores
                (nombre, telefono, correo, direccion)
                VALUES (?, ?, ?, ?)";

        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute($datos);
    }

    public function actualizar($datos){
        $sql = "UPDATE proveedores SET
                nombre = ?, telefono = ?,
                correo = ?, direccion = ?
                WHERE id_proveedor = ?";

        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute($datos);
    }

    public function eliminar($id){
        $sql = "DELETE FROM proveedores
                WHERE id_proveedor = ?
                AND NOT EXISTS (
                    SELECT 1 FROM productos
                    WHERE productos.id_proveedor = proveedores.id_proveedor
                )
                AND NOT EXISTS (
                    SELECT 1 FROM movimientos
                    WHERE movimientos.id_proveedor = proveedores.id_proveedor
                )";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);

        return $consulta->rowCount() > 0;
    }
}