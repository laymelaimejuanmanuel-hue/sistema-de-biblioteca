<?php
require_once __DIR__ . "/../modelos/bibliotecario.php";

class BibliotecarioControlador {
    public function listar() {
        $bibliotecarios = Bibliotecario::listar();
        require __DIR__ . "/../vistas/lista_Bibliotecarios.php";
    }
    public function registrar() {
        if (isset($_POST["nombre"])) {
            $bibliotecario = new Bibliotecario(
                $_POST["nombre"],
                $_POST["apellido"],
                $_POST["dni"],
                $_POST["telefono"],
                $_POST["turno"]
            );

            $bibliotecario->guardar();
            header("Location: index.php?modulo=bibliotecarios");
            exit;
        }

        $titulo = "Registrar bibliotecario";
        $textoBoton = "Registrar";
        $colorBoton = "btn-guardar";

        $nombre = "";
        $apellido = "";
        $dni = "";
        $telefono = "";
        $turno = "";

        require __DIR__ . "/../vistas/bibliotecario.php";
    }
    public function editar() {
        $id = $_GET["id"];

        if (isset($_POST["nombre"])) {
            $bibliotecario = new Bibliotecario(
                $_POST["nombre"],
                $_POST["apellido"],
                $_POST["dni"],
                $_POST["telefono"],
                $_POST["turno"]
            );

            $bibliotecario->actualizar($id);
            header("Location: index.php?modulo=bibliotecarios");
            exit;
        }

        $registro = Bibliotecario::buscarPorId($id);

        $titulo = "Editar bibliotecario #" . $id;
        $textoBoton = "Actualizar";
        $colorBoton = "btn-actualizar";

        $nombre = $registro["NOMBRE"];
        $apellido = $registro["APELLIDO"];
        $dni = $registro["DNI"];
        $telefono = $registro["TELEFONO"];
        $turno = $registro["TURNO"];

        require __DIR__ . "/../vistas/bibliotecario.php";
    }

    // Eliminar un registro
    public function eliminar() {
        try {
            Bibliotecario::eliminar($_GET["id"]);
            header("Location: index.php?modulo=bibliotecarios");
        } catch (PDOException $e) {
            header("Location: index.php?modulo=bibliotecarios&error=1");
        }
        exit;
    }
}
?>
