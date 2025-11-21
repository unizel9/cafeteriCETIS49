<?php
// controlador/AuthController.php
require_once __DIR__ . '/../config/session_bootstrap.php';
require_once __DIR__ . '/../modelo/UsuarioModel.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$accion = $method === 'POST'
    ? ($_POST['accion'] ?? '')
    : ($_GET['accion'] ?? '');

if ($method === 'POST' && $accion === 'login') {

    if (!validar_csrf($_POST['csrf'] ?? '')) {
        header('Location: ../vista/login.php?error=' . urlencode('CSRF inválido'));
        exit;
    }

    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['pass'] ?? '';

    if ($email === '' || $pass === '') {
        header('Location: ../vista/login.php?error=' . urlencode('Completa todos los campos'));
        exit;
    }

    $m = new UsuarioModel();
    $u = $m->buscarPorEmail($email);

    if (!$u || !password_verify($pass, $u['pass_hash'])) {
        header('Location: ../vista/login.php?error=' . urlencode('Credenciales inválidas'));
        exit;
    }

    $_SESSION['usuario'] = [
        'id'     => $u['id'],
        'nombre' => $u['nombre'],
        'email'  => $u['email'],
        'rol'    => $u['rol'],
    ];

    session_regenerate_id(true);

    header('Location: ../vista/dashboard.php');
    exit;
}

if ($accion === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
    header('Location: ../vista/login.php?ok=' . urlencode('Sesión cerrada'));
    exit;
}

header('Location: ../vista/login.php');
