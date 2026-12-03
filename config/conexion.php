<?php
class Conectar {
    const servidor = "localhost";
    const usuario = "root";
    const contra = "";
    const base = "biblioteca";

    public static function conexion() {
        $pdo = new PDO("mysql:host=" . self::servidor . ";dbname=" . self::base . ";charset=utf8mb4", self::usuario, self::contra);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
     }
}
?>
