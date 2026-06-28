<?php
require_once __DIR__ . "/../../models/producto.php";

class ProductoController{
    public function index(){
        $productos = Producto::obtenerTodos();
        require_once __DIR__ . "/../views/productos/index.php";
    }

    public function crear(){
        require_once __DIR__ . "/../views/productos/crear.php";
    }

    public function guardar(){
        if(!empty($_POST["nombre"]) && !empty($_POST["categoria"]) && !empty($_POST["precio"])
       && !empty($_POST["stock"])){
          Producto::guardar($_POST["nombre"], $_POST["categoria"], $_POST["precio"],
          $_POST["stock"]);
    
        }

        header("Location: index.php");
    }

    public function editar(){
        $producto = Producto::obtenerPorId($_GET["id"]);
        require_once __DIR__ . "/../views/productos//editar.php";
    }

    public function actualizar(){
        Producto::actualizar($_POST["id"], $_POST["nombre"], $_POST["categoria"],
           $_POST["precio"], $_POST["stock"]);
        
           header("Location: index.php");
    }

    public function eliminar(){
        Producto::eliminar($_GET["id"]);
        header("Location: index.php");
    } 
}