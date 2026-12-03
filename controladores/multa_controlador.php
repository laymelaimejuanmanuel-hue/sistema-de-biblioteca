<?php
require_once __DIR__ . "/../modelos/multa.php";

class MultaControlador {
    public function listar() {
        $multas = Multa::listar();
        require __DIR__ . "/../vistas/lista_Multas.php";
    }
    public function registrar() {
        if (isset($_POST["monto"])) {
            $multa = new Multa(
                $_POST["monto"],
                $_POST["motivo"],
                $_POST["fecha"],
                $_POST["estado"],
                $_POST["id_prestamo"]
            );

            $multa->guardar();
            header("Location: index.php?modulo=multas");
            exit;
        }

        $titulo = "Registrar multa";
        $textoBoton = "Registrar";
        $colorBoton = "btn-guardar";

        $monto = "";
        $motivo = "";
        $fecha = "";
        $estado = "";
        $id_prestamo = "";

        require __DIR__ . "/../vistas/multa.php";
    }
    public function editar() {
        $id = $_GET["id"];

        if (isset($_POST["monto"])) {
            $multa = new Multa(
                $_POST["monto"],
                $_POST["motivo"],
                $_POST["fecha"],
                $_POST["estado"],
                $_POST["id_prestamo"]
            );

            $multa->actualizar($id);
            header("Location: index.php?modulo=multas");
            exit;
        }

        $registro = Multa::buscarPorId($id);

        $titulo = "Editar multa #" . $id;
        $textoBoton = "Actualizar";
        $colorBoton = "btn-actualizar";

        $monto = $registro["MONTO"];
        $motivo = $registro["MOTIVO"];
        $fecha = $registro["FECHA"];
        $estado = $registro["ESTADO"];
        $id_prestamo = $registro["ID_PRESTAMO"];

        require __DIR__ . "/../vistas/multa.php";
    }
    public function eliminar() {
        try {
            Multa::eliminar($_GET["id"]);
            header("Location: index.php?modulo=multas");
        } catch (PDOException $e) {
            header("Location: index.php?modulo=multas&error=1");
        }
        exit;
    }
}
?>
