<?php
// modelo/UsuarioModel.php
require_once __DIR__ . '/AppModel.php';

class UsuarioModel extends AppModel {

    public function buscarPorEmail(string $email): ?array {
        $sql = "SELECT u.id, u.nombre, u.email, u.pass_hash, r.nombre AS rol
                FROM usuarios u
                JOIN roles r ON r.id = u.id_rol
                WHERE u.email = ? AND u.activo = 1
                LIMIT 1";

        $st = $this->db->prepare($sql);
        if (!$st) {
            throw new RuntimeException('Error en prepare: ' . $this->db->error);
        }

        $st->bind_param('s', $email);
        $st->execute();
        $res = $st->get_result()->fetch_assoc();
        $st->close();

        return $res ?: null;
    }
}
