<?php
require_once __DIR__ . "/../config/conexion.php";

class Bibliotecario {

    private $nombre;
    private $apellido;
    private $dni;
    private $telefono;
    private $turno;

    public function __construct($nombre, $apellido, $dni, $telefono, $turno) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->dni = $dni;
        $this->telefono = $telefono;
        $this->turno = $turno;
    }
    public function guardar() {
        $pdo = Conectar::conexion();
        $sql = "INSERT INTO bibliotecarios (NOMBRE, APELLIDO, DNI, TELEFONO, TURNO) VALUES (?, ?, ?, ?, ?)";
        $datos = $pdo->prepare($sql);
        $datos->execute([$this->nombre, $this->apellido, $this->dni, $this->telefono, $this->turno]);
    }
    public static function listar() {
        $pdo = Conectar::conexion();
        $lista = $pdo->query("SELECT * FROM bibliotecarios ORDER BY ID ASC");
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscarPorId($id) {
        $pdo = Conectar::conexion();
        $bus = $pdo->prepare("SELECT * FROM bibliotecarios WHERE ID = ?");
        $bus->execute([$id]);
        return $bus->fetch(PDO::FETCH_ASSOC);
    }
    public function actualizar($id) {
        $pdo = Conectar::conexion();
        $sql = "UPDATE bibliotecarios SET NOMBRE = ?, APELLIDO = ?, DNI = ?, TELEFONO = ?, TURNO = ? WHERE ID = ?";
        $actu = $pdo->prepare($sql);
        $actu->execute([$this->nombre, $this->apellido, $this->dni, $this->telefono, $this->turno, $id]);
    }
    public static function eliminar($id) {
        $pdo = Conectar::conexion();
        $eli = $pdo->prepare("DELETE FROM bibliotecarios WHERE ID = ?");
        $eli->execute([$id]);
    }
}

?>
