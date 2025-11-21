<?php
// config/Conexion.php

class Conexion {
    public static function conectar(): mysqli {
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $db   = 'cafeteria_bd';

        $mysqli = new mysqli($host, $user, $pass, $db);
        if ($mysqli->connect_errno) {
            throw new RuntimeException('Error de conexión: ' . $mysqli->connect_error);
        }

        $mysqli->set_charset('utf8mb4');
        return $mysqli;
    }
}
