<?php
require_once __DIR__ . "/../config/conexion.php";

class Libro {

    private $titulo;
    private $stock;
    private $id_autor;
    private $id_categoria;

    public function __construct($titulo, $stock, $id_autor, $id_categoria) {
        $this->titulo = $titulo;
        $this->stock = $stock;
        $this->id_autor = $id_autor;
        $this->id_categoria = $id_categoria;
    }
    public function guardar() {
        $pdo = Conectar::conexion();
        $sql = "INSERT INTO libros (TITULO, STOCK, ID_AUTOR, ID_CATEGORIA) VALUES (?, ?, ?, ?)";
        $datos = $pdo->prepare($sql);
        $datos->execute([$this->titulo, $this->stock, $this->id_autor, $this->id_categoria]);
    }
    public static function listar() {
        $pdo = Conectar::conexion();
        $lista = $pdo->query("SELECT * FROM libros ORDER BY ID ASC");
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscarPorId($id) {
        $pdo = Conectar::conexion();
        $bus = $pdo->prepare("SELECT * FROM libros WHERE ID = ?");
        $bus->execute([$id]);
        return $bus->fetch(PDO::FETCH_ASSOC);
    }
    public function actualizar($id) {
        $pdo = Conectar::conexion();
        $sql = "UPDATE libros SET TITULO = ?, STOCK = ?, ID_AUTOR = ?, ID_CATEGORIA = ? WHERE ID = ?";
        $actu = $pdo->prepare($sql);
        $actu->execute([$this->titulo, $this->stock, $this->id_autor, $this->id_categoria, $id]);
    }
    public static function eliminar($id) {
        $pdo = Conectar::conexion();
        $eli = $pdo->prepare("DELETE FROM libros WHERE ID = ?");
        $eli->execute([$id]);
    }
}
?>
