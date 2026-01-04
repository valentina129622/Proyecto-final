<?php
class Conexion {
    public static function conectar() {
        return new PDO(
            "mysql:host=localhost;dbname=distrimascotas",
            "root",
            "",
            array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
        );
    }
}
