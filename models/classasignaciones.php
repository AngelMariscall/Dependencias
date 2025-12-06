<?php
require_once("/database/conexionpg.php");
class Asignaciones {
    private $conexion;

    function __construct($conex) {
        $this->conexion = $conex;
    }

    function insertar($id_empleados, $id_mobiliario, $fecha) {
        $sql = "INSERT INTO asignaciones (id_empleados, id_mobiliario, fecha) VALUES ($id_empleados, $id_mobiliario, '$fecha')";
        $this->conexion->ejecutar($sql);
    }

    function listar() {
        $sql = "SELECT * FROM asignaciones";
        return $this->conexion->ejecutar($sql);
    }

    function modificar($id, $id_empleados, $id_mobiliario, $fecha) {
        $sql = "UPDATE asignaciones SET id_empleados=$id_empleados, id_mobiliario=$id_mobiliario, fecha='$fecha' WHERE id_asignaciones=$id";
        $this->conexion->ejecutar($sql);
    }

    function eliminar($id) {
        $sql = "DELETE FROM asignaciones WHERE id_asignaciones=$id";
        $this->conexion->ejecutar($sql);
    }

    function buscar($id) {
        $sql = "SELECT * FROM asignaciones WHERE id_asignaciones=$id";
        return $this->conexion->ejecutar($sql);
    }
}
?>