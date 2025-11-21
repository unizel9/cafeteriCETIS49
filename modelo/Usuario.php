<?php
// modelo/Usuario.php (mysqli)
require_once __DIR__ . '/../config/Conexion.php';


class Usuario {
private mysqli $db;
public function __construct(){ $this->db = Conexion::conectar(); }


public function crear(string $nombre, string $email, string $pass, string $rol = 'empleado'): bool {
$hash = password_hash($pass, PASSWORD_BCRYPT);
$sql = "INSERT INTO usuarios(nombre,email,password_hash,rol) VALUES(?,?,?,?)";
$st = $this->db->prepare($sql);
if(!$st){ throw new RuntimeException('Prep error: '.$this->db->error); }
$email = strtolower(trim($email));
$st->bind_param('ssss', $nombre, $email, $hash, $rol);
$ok = $st->execute();
$st->close();
return $ok;
}


public function buscarPorEmail(string $email): ?array {
$sql = "SELECT * FROM usuarios WHERE email=? LIMIT 1";
$st = $this->db->prepare($sql);
if(!$st){ throw new RuntimeException('Prep error: '.$this->db->error); }
$email = strtolower(trim($email));
$st->bind_param('s', $email);
$st->execute();
$res = $st->get_result();
$row = $res?->fetch_assoc();
$st->close();
return $row ?: null;
}


public function autenticar(string $email, string $pass): ?array {
$u = $this->buscarPorEmail($email);
if (!$u) return null;
if (!password_verify($pass, $u['password_hash'])) return null;
unset($u['password_hash']);
return $u;
}


// Helpers de sesión/rol
public static function exigirLogin(): void {
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['usuario'])) {
header('Location: ../vistas/login.php?error=' . urlencode('Inicia sesión'));
exit;
}
}


public static function exigirRol(array $roles): void {
self::exigirLogin();
$rol = $_SESSION['usuario']['rol'] ?? '';
if (!in_array($rol, $roles, true)) {
header('Location: ../vistas/panel_inicio.php?error=' . urlencode('Sin permiso'));
exit;
}
}
}