<?php session_start(); $error = $_GET['error'] ?? ''; $ok = $_GET['ok'] ?? ''; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login | Cafetería</title>
<link rel="stylesheet" href="../assets/estilos.css" />
</head>
<body class="centered fondo-login">
<div class="card">
<h1>☕ Cafetería – Iniciar sesión</h1>
<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($ok): ?><div class="alert ok"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
<form action="../controlador/UsuarioController.php" method="POST">
<label>Correo</label>
<input type="email" name="email" required />
<label>Contraseña</label>
<input type="password" name="password" required />
<button type="submit">Entrar</button>
<br><br>
<a href="catalogo_publico.php">soy cliente</a>
</form>
<p class="muted">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
</div>
</body>
</html>