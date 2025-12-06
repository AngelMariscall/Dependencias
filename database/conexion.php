<?php
 class conexion {
    private $host;
    private $nombreBD;
    private $usuario;
    private $password;
    private $conexion;


    function __construct ($hts, $db, $usr, $pwd) {
        $this->host = $hts;
        $this->nombreBD = $db;
        $this->usuario = $usr;
        $this->password = $pwd;
        $this->conexionDB = null;
    }

    function conectar(){
        $cadenaConexion = " host=".$this->host;
        $cadenaConexion .= " dbname=".$this->nombreBD;
        $cadenaConexion .= " user=".$this->usuario;
        $cadenaConexion .= " password=".$this->password;
        $this->conexionDB= pg_connect($cadenaConexion);
    }

    function desconectar(){
        pg_close($this->conexionDB);
    }

    function ejecutar($sql){
        return pg_query($this->conexionDB, $sql);
    }

    function getConexion(){
        return $this->conexionDB;
    }
 }
?>