<?php

require_once "controladores/autor_controlador.php";
require_once "controladores/bibliotecario_controlador.php";
require_once "controladores/categoria_controlador.php";
require_once "controladores/lector_controlador.php";
require_once "controladores/libro_controlador.php";
require_once "controladores/multa_controlador.php";
require_once "controladores/prestamo_controlador.php";

// Crear los controladores
$autor = new AutorControlador();
$bibliotecario = new BibliotecarioControlador();
$categoria = new CategoriaControlador();
$lector = new LectorControlador();
$libro = new LibroControlador();
$multa = new MultaControlador();
$prestamo = new PrestamoControlador();

// Identificar el módulo
$modulo = isset($_GET["modulo"]) ? $_GET["modulo"] : "inicio";

// Identificar la acción
$accion = isset($_GET["accion"]) ? $_GET["accion"] : "listar";

// Seleccionar el módulo
if ($modulo == "autores") {
    $controlador = $autor;

} elseif ($modulo == "bibliotecarios") {
    $controlador = $bibliotecario;

} elseif ($modulo == "categorias") {
    $controlador = $categoria;

} elseif ($modulo == "lectores") {
    $controlador = $lector;

} elseif ($modulo == "libros") {
    $controlador = $libro;

} elseif ($modulo == "multas") {
    $controlador = $multa;

} elseif ($modulo == "prestamos") {
    $controlador = $prestamo;

} else {
    require "vistas/inicio.php";
    exit;
}

// Ejecutar la acción
if ($accion == "registrar") {
    $controlador->registrar();

} elseif ($accion == "editar") {
    $controlador->editar();

} elseif ($accion == "eliminar") {
    $controlador->eliminar();

} else {
    $controlador->listar();
}

?>
