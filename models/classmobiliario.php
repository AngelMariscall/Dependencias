<?php
require_once("/database/conexionpg.php");
class Mobiliario {
    private $conexion;

    function __construct($conex) {
        $this->conexion = $conex;
    }

    function insertar($nombre, $numero_inventario, $id_dependencias) {
        $sql = "INSERT INTO mobiliario (nombre, numero_inventario, id_dependencias) VALUES ('$nombre', '$numero_inventario', $id_dependencias)";
        $this->conexion->ejecutar($sql);
    }

    function listar() {
        $sql = "SELECT * FROM mobiliario";
        return $this->conexion->ejecutar($sql);
    }

    function modificar($id, $nombre, $numero_inventario, $id_dependencias) {
        $sql = "UPDATE mobiliario SET nombre='$nombre', numero_inventario='$numero_inventario', id_dependencias=$id_dependencias WHERE id_mobiliario=$id";
        $this->conexion->ejecutar($sql);
    }

    function eliminar($id) {
        $sql = "DELETE FROM mobiliario WHERE id_mobiliario=$id";
        $this->conexion->ejecutar($sql);
    }

    function buscar($id) {
        $sql = "SELECT * FROM mobiliario WHERE id_mobiliario=$id";
        return $this->conexion->ejecutar($sql);
    }
}
?>