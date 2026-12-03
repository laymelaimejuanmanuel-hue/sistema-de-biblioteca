<?php
require_once __DIR__ . "/../modelos/categoria.php";

class CategoriaControlador {
    public function listar() {
        $categorias = Categoria::listar();
        require __DIR__ . "/../vistas/lista_Categorias.php";
    }

    // Mostrar el formulario en blanco y guardar
    public function registrar() {
        if (isset($_POST["nombre"])) {
            $categoria = new Categoria(
                $_POST["nombre"],
                $_POST["descripcion"]
            );

            $categoria->guardar();
            header("Location: index.php?modulo=categorias");
            exit;
        }

        $titulo = "Registrar categoría";
        $textoBoton = "Registrar";
        $colorBoton = "btn-guardar";

        $nombre = "";
        $descripcion = "";

        require __DIR__ . "/../vistas/categoria.php";
    }
    public function editar() {
        $id = $_GET["id"];

        if (isset($_POST["nombre"])) {
            $categoria = new Categoria(
                $_POST["nombre"],
                $_POST["descripcion"]
            );

            $categoria->actualizar($id);
            header("Location: index.php?modulo=categorias");
            exit;
        }

        $registro = Categoria::buscarPorId($id);

        $titulo = "Editar categoría #" . $id;
        $textoBoton = "Actualizar";
        $colorBoton = "btn-actualizar";

        $nombre = $registro["NOMBRE"];
        $descripcion = $registro["DESCRIPCION"];

        require __DIR__ . "/../vistas/categoria.php";
    }
    public function eliminar() {
        try {
            Categoria::eliminar($_GET["id"]);
            header("Location: index.php?modulo=categorias");
        } catch (PDOException $e) {
            header("Location: index.php?modulo=categorias&error=1");
        }
        exit;
    }
}
?>
