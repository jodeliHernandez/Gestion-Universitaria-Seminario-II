<?php

class ConexionBD {

    public static function cBD() {
        try {
            $bd = new PDO("mysql:host=localhost;dbname=universidad", "root", "");
            $bd->exec("set names utf8");
            $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $bd;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

}
