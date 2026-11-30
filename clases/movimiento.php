<?php
require_once(__DIR__ . '/Conexion.php');

class Movimiento {

    private PDO $conexion;

    public function __construct(){
        $instancia = new Conexion();
        $this->conexion = $instancia->conectar();
        $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function registrarEntrada($producto, $cantidad,
                                     $motivo, $observaciones, $proveedor){

        return $this->registrar(
            $producto, 'Entrada', $cantidad,
            $motivo, $observaciones, $proveedor
        );
    }

    public function registrarSalida($producto, $cantidad,
                                    $motivo, $observaciones){

        return $this->registrar(
            $producto, 'Salida', $cantidad,
            $motivo, $observaciones, null
        );
    }

    private function registrar($producto, $tipo, $cantidad,
                               $motivo, $observaciones, $proveedor){

        if($cantidad <= 0){
            return false;
        }

        try{

            $this->conexion->beginTransaction();

            if($tipo == 'Entrada'){

                $sql = "UPDATE productos
                        SET stock = stock + ?
                        WHERE id_producto = ?";

                $consulta = $this->conexion->prepare($sql);
                $consulta->execute([$cantidad, $producto]);

            }else{

                $sql = "UPDATE productos
                        SET stock = stock - ?
                        WHERE id_producto = ?
                        AND stock >= ?";

                $consulta = $this->conexion->prepare($sql);
                $consulta->execute([
                    $cantidad, $producto, $cantidad
                ]);
            }

            if($consulta->rowCount() == 0){
                $this->conexion->rollBack();
                return false;
            }

            $sql = "INSERT INTO movimientos
                    (id_producto, tipo, cantidad, motivo,
                    observaciones, id_proveedor)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $consulta = $this->conexion->prepare($sql);

            $consulta->execute([
                $producto, $tipo, $cantidad,
                $motivo, $observaciones, $proveedor
            ]);

            $this->conexion->commit();

            return true;

        }catch(PDOException $e){

            if($this->conexion->inTransaction()){
                $this->conexion->rollBack();
            }

            return false;
        }
    }
}