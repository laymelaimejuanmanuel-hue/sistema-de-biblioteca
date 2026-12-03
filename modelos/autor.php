<?php
require_once __DIR__ . "/../config/conexion.php";

class Autor {

    private $nombre;
    private $apellido;
    private $nacionalidad;

    public function __construct($nombre, $apellido, $nacionalidad) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->nacionalidad = $nacionalidad;
    }
    public function guardar() {
        $pdo = Conectar::conexion();
        $sql = "INSERT INTO autores (NOMBRE, APELLIDO, NACIONALIDAD) VALUES (?, ?, ?)";
        $datos = $pdo->prepare($sql);
        $datos->execute([$this->nombre, $this->apellido, $this->nacionalidad]);
    }
    public static function listar() {
        $pdo = Conectar::conexion();
        $lista = $pdo->query("SELECT * FROM autores ORDER BY ID ASC");
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscarPorId($id) {
        $pdo = Conectar::conexion();
        $bus = $pdo->prepare("SELECT * FROM autores WHERE ID = ?");
        $bus->execute([$id]);
        return $bus->fetch(PDO::FETCH_ASSOC);
    }
    public function actualizar($id) {
        $pdo = Conectar::conexion();
        $sql = "UPDATE autores SET NOMBRE = ?, APELLIDO = ?, NACIONALIDAD = ? WHERE ID = ?";
        $actu = $pdo->prepare($sql);
        $actu->execute([$this->nombre, $this->apellido, $this->nacionalidad, $id]);
    }
    public static function eliminar($id) {
        $pdo = Conectar::conexion();
        $eli = $pdo->prepare("DELETE FROM autores WHERE ID = ?");
        $eli->execute([$id]);
    }
}

?>
