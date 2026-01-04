<?php
require_once "config/conexion.php";

class Usuario {

    public static function insertar($nombre, $correo, $telefono) {
        $stmt = Conexion::conectar()->prepare(
            "INSERT INTO usuarios (nombre, correo, telefono)
             VALUES (:n, :c, :t)"
        );
        $stmt->bindParam(":n", $nombre);
        $stmt->bindParam(":c", $correo);
        $stmt->bindParam(":t", $telefono);
        return $stmt->execute();
    }

    public static function listar() {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM usuarios");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function obtener($id) {
        $stmt = Conexion::conectar()->prepare(
            "SELECT * FROM usuarios WHERE id = :id"
        );
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public static function modificar($id, $nombre, $correo, $telefono) {
        $stmt = Conexion::conectar()->prepare(
            "UPDATE usuarios
             SET nombre=:n, correo=:c, telefono=:t
             WHERE id=:id"
        );
        $stmt->bindParam(":n", $nombre);
        $stmt->bindParam(":c", $correo);
        $stmt->bindParam(":t", $telefono);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public static function eliminar($id) {
        $stmt = Conexion::conectar()->prepare(
            "DELETE FROM usuarios WHERE id = :id"
        );
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
