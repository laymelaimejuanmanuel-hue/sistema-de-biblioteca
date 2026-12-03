<?php
require_once __DIR__ . "/../modelos/libro.php";

class LibroControlador {
    public function listar() {
        $libros = Libro::listar();
        require __DIR__ . "/../vistas/lista_Libros.php";
    }

    // Mostrar el formulario en blanco y guardar
    public function registrar() {
        if (isset($_POST["titulo"])) {
            $libro = new Libro(
                $_POST["titulo"],
                $_POST["stock"],
                $_POST["id_autor"],
                $_POST["id_categoria"]
            );

            $libro->guardar();
            header("Location: index.php?modulo=libros");
            exit;
        }

        $titulo = "Registrar libro";
        $textoBoton = "Registrar";
        $colorBoton = "btn-guardar";

        $titulo = "";
        $stock = "";
        $id_autor = "";
        $id_categoria = "";

        require __DIR__ . "/../vistas/libro.php";
    }
    public function editar() {
        $id = $_GET["id"];

        if (isset($_POST["titulo"])) {
            $libro = new Libro(
                $_POST["titulo"],
                $_POST["stock"],
                $_POST["id_autor"],
                $_POST["id_categoria"]
            );

            $libro->actualizar($id);
            header("Location: index.php?modulo=libros");
            exit;
        }

        $registro = Libro::buscarPorId($id);

        $titulo = "Editar libro #" . $id;
        $textoBoton = "Actualizar";
        $colorBoton = "btn-actualizar";

        $titulo = $registro["TITULO"];
        $stock = $registro["STOCK"];
        $id_autor = $registro["ID_AUTOR"];
        $id_categoria = $registro["ID_CATEGORIA"];

        require __DIR__ . "/../vistas/libro.php";
    }
    public function eliminar() {
        try {
            Libro::eliminar($_GET["id"]);
            header("Location: index.php?modulo=libros");
        } catch (PDOException $e) {
            header("Location: index.php?modulo=libros&error=1");
        }
        exit;
    }
}
?>
