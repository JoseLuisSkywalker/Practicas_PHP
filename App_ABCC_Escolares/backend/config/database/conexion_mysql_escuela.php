<?php

// Código para Hosting
/*
class ConexionBDEscuela {
    private $conexion;
    private $host = "fdb1028.awardspace.net";
    private $port = "3306";
    private $usuario = "TU_USUARIO";
    private $password = "TU_PASSWORD";
    private $bd = "TU_BD";

    public function __construct() {
        $this->conexion = new PDO(
            "mysql:host=$this->host;port=$this->port;dbname=$this->bd;charset=utf8mb4",
            $this->usuario,
            $this->password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    public function getConexion() {
        return $this->conexion;
    }
}
*/

// Código para local mediante XAMPP
class ConexionBDEscuela {
    private $conexion;
    private $host = "localhost:3306";
    private $usuario = "joseluis";
    private $password = "joseluis";
    private $bd = "BD_Escuela_Web_2026";

    public function __construct() {
        $this->conexion = new PDO(
            "mysql:host=$this->host;dbname=$this->bd;charset=utf8mb4",
            $this->usuario,
            $this->password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    public function getConexion() {
        return $this->conexion;
    }
}
?>