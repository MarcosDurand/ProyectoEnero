<?php

class Conexion{
    private $host = "localhost";
    private $db_name = "compras";
    private $username = "root";
    private $password = "";
    private $conexion;

    public function getConexion(){
        $this->conexion = null;
        try{
            $this->conexion = new PDO(
                "mysql:host" . $this->host . ";dbname" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );

            //Lanza excepciones si hay errores SQL
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch (PDOException $e){
            die("Error de conexión: " . $e->getMessage());
        }
        return $this->conexion;
    }
}
?>