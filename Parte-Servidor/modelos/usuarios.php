<?php
class Usuario
{
    private $id;
    private $nombre;
    private $usuario;
    private $password;
    private $tipo;
    private $fecha_registro;

    public function __construct($nombre = "", $usuario = "", $password = "", $tipo = 2, $fecha_registro = "")
    {
        $this->id = null;
        $this->nombre = $nombre;
        $this->usuario = $usuario;
        $this->password = $password;
        $this->tipo = $tipo;
        $this->fecha_registro = $fecha_registro;
    }

    // getters and setters
    public function getId() {
         return $this->id; 
         }
    public function setId($id) {
         $this->id = $id; 
         }

    public function getUsuario() { 
         return $this->usuario; 
         }

    public function setUsuario($usuario) { 
         $this->usuario = $usuario; 
         }

    public function getPassword() { 
        return $this->password; 
        }

    public function setPassword($password) { 
        $this->password = $password; 
        }

    public function getNombre() { 
        return $this->nombre; 
        }

    public function setNombre($nombre) { 
        $this->nombre = $nombre; 
        }

    public function getTipo() { 
        return $this->tipo; 
        }

    public function setTipo($tipo) { 
        $this->tipo = $tipo; 
        }
}