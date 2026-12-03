<?php
require_once __DIR__ . "/../config/conexion.php";

class Prestamo {

    private $fecha_prestamo;
    private $fecha_limite;
    private $fecha_devolucion;
    private $estado;
    private $id_lector;
    private $id_libro;
    private $id_bibliotecario;

    public function __construct($fecha_prestamo, $fecha_limite, $fecha_devolucion, $estado, $id_lector, $id_libro, $id_bibliotecario) {
        $this->fecha_prestamo = $fecha_prestamo;
        $this->fecha_limite = $fecha_limite;
        $this->fecha_devolucion = $fecha_devolucion;
        $this->estado = $estado;
        $this->id_lector = $id_lector;
        $this->id_libro = $id_libro;
        $this->id_bibliotecario = $id_bibliotecario;
    }
    public function guardar() {
        $pdo = Conectar::conexion();
        $sql = "INSERT INTO prestamos (FECHA_PRESTAMO, FECHA_LIMITE, FECHA_DEVOLUCION, ESTADO, ID_LECTOR, ID_LIBRO, ID_BIBLIOTECARIO) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $datos = $pdo->prepare($sql);
        $datos->execute([$this->fecha_prestamo, $this->fecha_limite, $this->fecha_devolucion, $this->estado, $this->id_lector, $this->id_libro, $this->id_bibliotecario]);
    }
    public static function listar() {
        $pdo = Conectar::conexion();
        $lista = $pdo->query("SELECT * FROM prestamos ORDER BY ID ASC");
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscarPorId($id) {
        $pdo = Conectar::conexion();
        $bus = $pdo->prepare("SELECT * FROM prestamos WHERE ID = ?");
        $bus->execute([$id]);
        return $bus->fetch(PDO::FETCH_ASSOC);
    }
    public function actualizar($id) {
        $pdo = Conectar::conexion();
        $sql = "UPDATE prestamos SET FECHA_PRESTAMO = ?, FECHA_LIMITE = ?, FECHA_DEVOLUCION = ?, ESTADO = ?, ID_LECTOR = ?, ID_LIBRO = ?, ID_BIBLIOTECARIO = ? WHERE ID = ?";
        $actu = $pdo->prepare($sql);
        $actu->execute([$this->fecha_prestamo, $this->fecha_limite, $this->fecha_devolucion, $this->estado, $this->id_lector, $this->id_libro, $this->id_bibliotecario, $id]);
    }

    public static function eliminar($id) {
        $pdo = Conectar::conexion();
        $eli = $pdo->prepare("DELETE FROM prestamos WHERE ID = ?");
        $eli->execute([$id]);
    }
}

?>
