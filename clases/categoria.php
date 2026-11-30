<?php
require_once(__DIR__ . '/Conexion.php');

class Categoria {

    private PDO $conexion;

    public function __construct(){
        $instancia = new Conexion();
        $this->conexion = $instancia->conectar();
        $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function listar(){
        return $this->conexion->query(
            "SELECT * FROM categorias ORDER BY nombre"
        )->fetchAll();
    }

    public function registrar($nombre){
        $sql = "INSERT INTO categorias (nombre) VALUES (?)";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute([$nombre]);
    }

    public function obtener($id){
        $sql = "SELECT * FROM categorias WHERE id_categoria = ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);
        return $consulta->fetch();
    }

    public function actualizar($nombre, $id){
        $sql = "UPDATE categorias SET nombre = ?
                WHERE id_categoria = ?";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute([$nombre, $id]);
    }

    public function existe($nombre, $id){
        $sql = "SELECT id_categoria FROM categorias
                WHERE nombre = ? AND id_categoria != ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$nombre, $id]);
        return $consulta->fetch() !== false;
    }

    public function eliminar($id){
        $sql = "DELETE FROM categorias
                WHERE id_categoria = ?
                AND NOT EXISTS (
                    SELECT 1 FROM productos
                    WHERE productos.id_categoria = categorias.id_categoria
                )";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);

        return $consulta->rowCount() > 0;
    }
}