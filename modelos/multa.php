<?php
require_once __DIR__ . "/../config/conexion.php";

class Multa {

    private $monto;
    private $motivo;
    private $fecha;
    private $estado;
    private $id_prestamo;

    public function __construct($monto, $motivo, $fecha, $estado, $id_prestamo) {
        $this->monto = $monto;
        $this->motivo = $motivo;
        $this->fecha = $fecha;
        $this->estado = $estado;
        $this->id_prestamo = $id_prestamo;
    }
    public function guardar() {
        $pdo = Conectar::conexion();
        $sql = "INSERT INTO multas (MONTO, MOTIVO, FECHA, ESTADO, ID_PRESTAMO) VALUES (?, ?, ?, ?, ?)";
        $datos = $pdo->prepare($sql);
        $datos->execute([$this->monto, $this->motivo, $this->fecha, $this->estado, $this->id_prestamo]);
    }
    public static function listar() {
        $pdo = Conectar::conexion();
        $lista = $pdo->query("SELECT * FROM multas ORDER BY ID ASC");
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscarPorId($id) {
        $pdo = Conectar::conexion();
        $bus = $pdo->prepare("SELECT * FROM multas WHERE ID = ?");
        $bus->execute([$id]);
        return $bus->fetch(PDO::FETCH_ASSOC);
    }
    public function actualizar($id) {
        $pdo = Conectar::conexion();
        $sql = "UPDATE multas SET MONTO = ?, MOTIVO = ?, FECHA = ?, ESTADO = ?, ID_PRESTAMO = ? WHERE ID = ?";
        $actu = $pdo->prepare($sql);
        $actu->execute([$this->monto, $this->motivo, $this->fecha, $this->estado, $this->id_prestamo, $id]);
    }
    public static function eliminar($id) {
        $pdo = Conectar::conexion();
        $eli = $pdo->prepare("DELETE FROM multas WHERE ID = ?");
        $eli->execute([$id]);
    }
}

?>
