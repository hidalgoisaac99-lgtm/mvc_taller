<?php

class Conexion{
    public static function conectar(){
        $host = "localhost:3307";
        $usuario = "root";
        $clave = "";
        $bd = "mvc_taller";

        $conn = new mysqli($host, $usuario, $clave, $bd);
    }
}