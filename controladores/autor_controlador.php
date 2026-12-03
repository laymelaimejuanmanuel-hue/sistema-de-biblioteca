<?php
require_once __DIR__ . "/../modelos/autor.php";
class AutorControlador {
    public function listar() {
        $autores = Autor::listar();
        require __DIR__ . "/../vistas/lista_Autores.php";
    }
    public function registrar() {
        if (isset($_POST["nombre"])) {
            $autor = new Autor(
                $_POST["nombre"],
                $_POST["apellido"],
                $_POST["nacionalidad"]
            );
            $autor->guardar();
            header("Location: index.php?modulo=autores");
            exit;
        }
        $titulo = "Registrar autor";
        $textoBoton = "Registrar";
        $colorBoton = "btn-guardar";
        $nombre = "";
        $apellido = "";
        $nacionalidad = "";
        require __DIR__ . "/../vistas/autor.php";
    }
    public function editar() {
        $id = $_GET["id"];

        if (isset($_POST["nombre"])) {
            $autor = new Autor(
                $_POST["nombre"],
                $_POST["apellido"],
                $_POST["nacionalidad"]
            );

            $autor->actualizar($id);
            header("Location: index.php?modulo=autores");
            exit;
        }

        $registro = Autor::buscarPorId($id);

        $titulo = "Editar autor #" . $id;
        $textoBoton = "Actualizar";
        $colorBoton = "btn-actualizar";

        $nombre = $registro["NOMBRE"];
        $apellido = $registro["APELLIDO"];
        $nacionalidad = $registro["NACIONALIDAD"];

        require __DIR__ . "/../vistas/autor.php";
    }
    public function eliminar() {
        try {
            Autor::eliminar($_GET["id"]);
            header("Location: index.php?modulo=autores");
        } catch (PDOException $e) {
            header("Location: index.php?modulo=autores&error=1");
        }
        exit;
    }
}
?>
