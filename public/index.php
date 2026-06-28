<?php
require_once __DIR__ . "/../controllers/productoController.php";

$controlador = new ProductoController();

$accion = $_GET["accion"] ?? "index";

if(method_exists($controlador, $accion)){
    $controlador->$accion();
} else {
    $controlador->index();
}
?>