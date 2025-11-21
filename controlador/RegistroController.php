<?php
require_once __DIR__ . '/../modelo/Usuario.php';
session_start();


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
header('Location: ../vistas/registro.php');
exit;
}


$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';
$rol = $_POST['rol'] ?? 'empleado';


if ($nombre === '' || $email === '' || $pass === '') {
header('Location: ../vistas/registro.php?error=' . urlencode('Completa todos los campos'));
exit;
}


try {
$m = new Usuario();
if ($m->buscarPorEmail($email)) {
header('Location: ../vistas/registro.php?error=' . urlencode('El correo ya está registrado'));
exit;
}
$ok = $m->crear($nombre, $email, $pass, $rol);
if (!$ok) throw new RuntimeException('No se pudo crear el usuario');
header('Location: ../vistas/login.php?ok=' . urlencode('Registro exitoso, ahora inicia sesión'));
} catch (Throwable $e) {
header('Location: ../vistas/registro.php?error=' . urlencode('Error: ' . $e->getMessage()));
}