<?php
require_once __DIR__ . "/../modelos/prestamo.php";

class PrestamoControlador {
    public function listar() {
        $prestamos = Prestamo::listar();
        require __DIR__ . "/../vistas/lista_Prestamos.php";
    }
    public function registrar() {
        if (isset($_POST["fecha_prestamo"])) {
            $prestamo = new Prestamo(
                $_POST["fecha_prestamo"],
                $_POST["fecha_limite"],
                $_POST["fecha_devolucion"] == "" ? null : $_POST["fecha_devolucion"],
                $_POST["estado"],
                $_POST["id_lector"],
                $_POST["id_libro"],
                $_POST["id_bibliotecario"]
            );

            $prestamo->guardar();
            header("Location: index.php?modulo=prestamos");
            exit;
        }

        $titulo = "Registrar préstamo";
        $textoBoton = "Registrar";
        $colorBoton = "btn-guardar";

        $fecha_prestamo = "";
        $fecha_limite = "";
        $fecha_devolucion = "";
        $estado = "";
        $id_lector = "";
        $id_libro = "";
        $id_bibliotecario = "";

        require __DIR__ . "/../vistas/prestamo.php";
    }
    public function editar() {
        $id = $_GET["id"];

        if (isset($_POST["fecha_prestamo"])) {
            $prestamo = new Prestamo(
                $_POST["fecha_prestamo"],
                $_POST["fecha_limite"],
                $_POST["fecha_devolucion"] == "" ? null : $_POST["fecha_devolucion"],
                $_POST["estado"],
                $_POST["id_lector"],
                $_POST["id_libro"],
                $_POST["id_bibliotecario"]
            );

            $prestamo->actualizar($id);
            header("Location: index.php?modulo=prestamos");
            exit;
        }

        $registro = Prestamo::buscarPorId($id);

        $titulo = "Editar préstamo #" . $id;
        $textoBoton = "Actualizar";
        $colorBoton = "btn-actualizar";

        $fecha_prestamo = $registro["FECHA_PRESTAMO"];
        $fecha_limite = $registro["FECHA_LIMITE"];
        $fecha_devolucion = $registro["FECHA_DEVOLUCION"];
        $estado = $registro["ESTADO"];
        $id_lector = $registro["ID_LECTOR"];
        $id_libro = $registro["ID_LIBRO"];
        $id_bibliotecario = $registro["ID_BIBLIOTECARIO"];

        require __DIR__ . "/../vistas/prestamo.php";
    }
    public function eliminar() {
        try {
            Prestamo::eliminar($_GET["id"]);
            header("Location: index.php?modulo=prestamos");
        } catch (PDOException $e) {
            header("Location: index.php?modulo=prestamos&error=1");
        }
        exit;
    }
}
?>
