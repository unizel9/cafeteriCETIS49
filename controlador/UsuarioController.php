<?php
// controlador/UsuarioController.php
session_start();
require_once __DIR__ . '/../config/conexion.php';

// Procesar solo si viene por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validación básica
    if ($email === '' || $password === '') {
        header('Location: ../vistas/login.php?error=' . urlencode('Llena todos los campos'));
        exit;
    }

    // Conexión BD
    $conexion = Conexion::conectar();
    if (!$conexion) {
        header('Location: ../vistas/login.php?error=' . urlencode('Error al conectar a la BD'));
        exit;
    }

    // Buscar usuario
    $sql = "SELECT id, nombre, email, password_hash, rol 
            FROM usuarios 
            WHERE email = ?
            LIMIT 1";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        header('Location: ../vistas/login.php?error=' . urlencode('Error en la base de datos'));
        exit;
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    // Validar existencia
    if ($resultado->num_rows === 0) {
        header('Location: ../vistas/login.php?error=' . urlencode('Usuario no encontrado'));
        exit;
    }

    $usuario = $resultado->fetch_assoc();

    // Verificar contraseña (hash)
    if (!password_verify($password, $usuario['password_hash'])) {
        header('Location: ../vistas/login.php?error=' . urlencode('Contraseña incorrecta'));
        exit;
    }

    // Guardar sesión (solo lo necesario)
    $_SESSION['usuario'] = [
        'id'     => (int)$usuario['id'],
        'nombre' => $usuario['nombre'],
        'email'  => $usuario['email'],
        'rol'    => $usuario['rol']
    ];

    // Redirigir según rol
    switch ($usuario['rol']) {
        case 'admin':
            header('Location: ../vistas/panel_admin.php');
            break;

        case 'empleado':
            header('Location: ../vistas/panel_empleado.php');
            break;

        default:
            header('Location: ../vistas/panel_inicio.php');
            break;
    }

    exit;
}

// Entrada directa → login
header('Location: ../vistas/login.php');
exit;
