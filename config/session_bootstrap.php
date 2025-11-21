<?php
// config/session_bootstrap.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cabeceras de seguridad básicas
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer-when-downgrade');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// ==== Helpers de sesión ====

function usuario_actual(): ?array {
    return $_SESSION['usuario'] ?? null;
}

function exigir_login(): void {
    if (empty($_SESSION['usuario'])) {
        header('Location: ../vista/login.php');
        exit;
    }
}

function exigir_roles(array $roles): void {
    exigir_login();
    $u   = usuario_actual();
    $rol = $u['rol'] ?? '';
    if (!in_array($rol, $roles, true)) {
        header('Location: ../vista/dashboard.php?error=' . urlencode('Sin permiso'));
        exit;
    }
}

// ==== CSRF ====
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf(): string {
    return $_SESSION['csrf_token'] ?? '';
}

function validar_csrf(string $t): bool {
    $token = $_SESSION['csrf_token'] ?? '';
    return $token !== '' && hash_equals($token, $t);
}
