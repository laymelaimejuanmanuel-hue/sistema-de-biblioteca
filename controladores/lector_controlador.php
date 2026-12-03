<?php
require_once __DIR__ . "/../modelos/lector.php";

class LectorControlador {
    public function listar() {
        $lectores = Lector::listar();
        require __DIR__ . "/../vistas/lista_Lectores.php";
    }

    // Mostrar el formulario en blanco y guardar
    public function registrar() {
        if (isset($_POST["nombre"])) {
            $lector = new Lector(
                $_POST["nombre"],
                $_POST["apellido"],
                $_POST["dni"],
                $_POST["telefono"],
                $_POST["direccion"],
                $_POST["correo"]
            );

            $lector->guardar();
            header("Location: index.php?modulo=lectores");
            exit;
        }

        $titulo = "Registrar lector";
        $textoBoton = "Registrar";
        $colorBoton = "btn-guardar";

        $nombre = "";
        $apellido = "";
        $dni = "";
        $telefono = "";
        $direccion = "";
        $correo = "";

        require __DIR__ . "/../vistas/lector.php";
    }
    public function editar() {
        $id = $_GET["id"];

        if (isset($_POST["nombre"])) {
            $lector = new Lector(
                $_POST["nombre"],
                $_POST["apellido"],
                $_POST["dni"],
                $_POST["telefono"],
                $_POST["direccion"],
                $_POST["correo"]
            );

            $lector->actualizar($id);
            header("Location: index.php?modulo=lectores");
            exit;
        }

        $registro = Lector::buscarPorId($id);

        $titulo = "Editar lector #" . $id;
        $textoBoton = "Actualizar";
        $colorBoton = "btn-actualizar";

        $nombre = $registro["NOMBRE"];
        $apellido = $registro["APELLIDO"];
        $dni = $registro["DNI"];
        $telefono = $registro["TELEFONO"];
        $direccion = $registro["DIRECCION"];
        $correo = $registro["CORREO"];

        require __DIR__ . "/../vistas/lector.php";
    }

    // Eliminar un registro
    public function eliminar() {
        try {
            Lector::eliminar($_GET["id"]);
            header("Location: index.php?modulo=lectores");
        } catch (PDOException $e) {
            header("Location: index.php?modulo=lectores&error=1");
        }
        exit;
    }
}
?>
