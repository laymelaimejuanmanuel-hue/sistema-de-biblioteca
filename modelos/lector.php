<?php
require_once __DIR__ . "/../config/conexion.php";

class Lector {

    private $nombre;
    private $apellido;
    private $dni;
    private $telefono;
    private $direccion;
    private $correo;

    public function __construct($nombre, $apellido, $dni, $telefono, $direccion, $correo) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->dni = $dni;
        $this->telefono = $telefono;
        $this->direccion = $direccion;
        $this->correo = $correo;
    }
    public function guardar() {
        $pdo = Conectar::conexion();
        $sql = "INSERT INTO lectores (NOMBRE, APELLIDO, DNI, TELEFONO, DIRECCION, CORREO) VALUES (?, ?, ?, ?, ?, ?)";
        $datos = $pdo->prepare($sql);
        $datos->execute([$this->nombre, $this->apellido, $this->dni, $this->telefono, $this->direccion, $this->correo]);
    }
    public static function listar() {
        $pdo = Conectar::conexion();
        $lista = $pdo->query("SELECT * FROM lectores ORDER BY ID ASC");
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function buscarPorId($id) {
        $pdo = Conectar::conexion();
        $bus = $pdo->prepare("SELECT * FROM lectores WHERE ID = ?");
        $bus->execute([$id]);
        return $bus->fetch(PDO::FETCH_ASSOC);
    }
    public function actualizar($id) {
        $pdo = Conectar::conexion();
        $sql = "UPDATE lectores SET NOMBRE = ?, APELLIDO = ?, DNI = ?, TELEFONO = ?, DIRECCION = ?, CORREO = ? WHERE ID = ?";
        $actu = $pdo->prepare($sql);
        $actu->execute([$this->nombre, $this->apellido, $this->dni, $this->telefono, $this->direccion, $this->correo, $id]);
    }
    public static function eliminar($id) {
        $pdo = Conectar::conexion();
        $eli = $pdo->prepare("DELETE FROM lectores WHERE ID = ?");
        $eli->execute([$id]);
    }
}

?>
