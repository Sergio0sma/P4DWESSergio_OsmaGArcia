<?php

class Conexion {

    public function __construct(
        private string $host="localhost",
        private string $user="root",
        private string $pass="",
        private string $db="practica4"
    )
    {
        $this->host    = $host;
        $this->db      = $db;
        $this->user    = $user;
        $this->pass    = $pass;
    }

    public function conectar() {
        try {
            $conexion = new PDO("mysql:host=$this->host;dbname=$this->db", $this->user, $this->pass);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            return $conexion;
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            return null;
        }
    }

    public function desconectar($conexion) {
        $conexion = null;
        
    }
}


?>