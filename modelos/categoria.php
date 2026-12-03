<?php
require_once __DIR__ . "/../config/conexion.php";

class Categoria {

    private $nombre;
    private $descripcion;

    public function __construct($nombre, $descripcion) {
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
    }
    public function guardar() {
        $pdo = Conectar::conexion();
        $sql = "INSERT INTO categorias (NOMBRE, DESCRIPCION) VALUES (?, ?)";
        $datos = $pdo->prepare($sql);
        $datos->execute([$this->nombre, $this->descripcion]);
    }
    public static function listar() {
        $pdo = Conectar::conexion();
        $lista = $pdo->query("SELECT * FROM categorias ORDER BY ID ASC");
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscarPorId($id) {
        $pdo = Conectar::conexion();
        $bus = $pdo->prepare("SELECT * FROM categorias WHERE ID = ?");
        $bus->execute([$id]);
        return $bus->fetch(PDO::FETCH_ASSOC);
    }
    public function actualizar($id) {
        $pdo = Conectar::conexion();
        $sql = "UPDATE categorias SET NOMBRE = ?, DESCRIPCION = ? WHERE ID = ?";
        $actu = $pdo->prepare($sql);
        $actu->execute([$this->nombre, $this->descripcion, $id]);
    }
    public static function eliminar($id) {
        $pdo = Conectar::conexion();
        $eli = $pdo->prepare("DELETE FROM categorias WHERE ID = ?");
        $eli->execute([$id]);
    }
}

?>
