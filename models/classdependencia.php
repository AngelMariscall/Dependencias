<?php
require_once("../database/conexionpg.php");
class dependencias {
    private $conexion;

    function __construct($conex) {
        $this->conexion = $conex;
    }

    function insertar($nombre, $responsable) {
        $sql = "INSERT INTO dependencia (nombre, responsable) VALUES ('$nombre', '$responsable')";
        $this->conexion->ejecutar($sql);
    }

    function listar() {
        $sql = "SELECT * FROM dependencia";
        return $this->conexion->ejecutar($sql);
    }

    function modificar($id, $nombre, $responsable) {
        $sql = "UPDATE dependencia SET nombre='$nombre', responsable='$responsable' WHERE id_dependencia=$id";
        $this->conexion->ejecutar($sql);
    }

    function eliminar($id) {
        $sql = "DELETE FROM dependencia WHERE id_dependencia=$id";
        $this->conexion->ejecutar($sql);
    }

    function buscar($id) {
        $sql = "SELECT * FROM dependencia WHERE id_dependencia=$id";
        return $this->conexion->ejecutar($sql);
    }
}
?>