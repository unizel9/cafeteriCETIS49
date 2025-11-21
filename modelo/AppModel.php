<?php
// modelo/AppModel.php
require_once __DIR__ . '/../config/Conexion.php';

class AppModel {
    protected mysqli $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public static function limpiar(string $s): string {
        return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8');
    }
}
