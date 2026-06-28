<?php

require_once __DIR__  . "/../../config/conexion.php";

Class Producto{
    public static function obtenerTodos(){
        $conn = Conexion::conectar();

        $sql ="SELECT id, nombre, categoria, precio, stock, FROM productos";
        $resultado = $conn->query($sql);
        
        if($resultado->num_rows > 0){
            while($fila = $resultado->fetch_assoc()){
                $productos[] = $fila;
            }
        }

        return $productos;
    }

    public static function obtenerPorId($id){
        $conn = Conexion::conectar();
        $sql = "SELECT id, nombre, categoria, precio, stock FROM productos WHERE id 
        = $id ";

        $resultado = $conn->query($sql);

        return $resultado->fetch_assoc();
    }

    public static function guardar($nombre, $categoria, $precio, $stock){
        $conn = Conexion::conectar();
        $sql = "INSERT INTO productos(nombre, categoria, precio, stock) VALUES
               ($nombre, $categoria, $precio, $stock)";

        return $conn->query($sql);
    }

    public static function actualizar($id, $nombre, $categoria, $precio, $stock){
        $conn = Conexion::conectar();

        $sql = "UPDATE productos SET nombre=$nombre, categoria=$categoria, precio=$precio,
        stock=$stock WHERE id=$id";

        return $conn->query($sql);
    }

    public static function eliminar($id){
        $conn = Conexion::conectar();

        $sql= "DELETE FROM productos WHERE id = $id";

        return $conn->query($sql);
    }


}