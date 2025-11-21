<?php
require_once __DIR__ . '/../modelo/Usuario.php';
require_once __DIR__ . '/../modelo/Producto.php';
Usuario::exigirLogin();
$u = $_SESSION['usuario'];

$m = new Producto();
$productos = array_filter($m->listar(), fn($p) => (int)$p['activo'] === 1);
$productos = array_slice($productos, 0, 6);

// Resolver URL de imágenes
function img_url_resolver(?string $ruta, $id): string {
  $ruta = trim((string)$ruta);
  if ($ruta === '') {
    return 'https://picsum.photos/seed/' . urlencode($id) . '/400/240';
  }
  if (stripos($ruta, 'http') === 0 || strpos($ruta, '/') === 0) {
    return $ruta;
  }
  return '../' . ltrim($ruta, '/');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel | Cafetería</title>
  <link rel="stylesheet" href="../assets/estilos.css">
  <style>
    body{ background:#1b130f url("../assets/fondo_cafe.jpg") center/cover fixed no-repeat; color:#f8f7f4; font-family: 'Segoe UI', Roboto, Inter, system-ui, -apple-system, sans-serif; margin:0; }
    .overlay{ position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:-1; }
    .wrap{ max-width:1100px; margin:18px auto; padding:0 12px; }
    header.topbar{ background: rgba(30,20,15,0.85); border-bottom:1px solid rgba(255,255,255,.08); border-radius:8px; padding:12px 20px; display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; box-shadow:0 6px 20px rgba(0,0,0,.45);}
    header.topbar h1{ font-family: Georgia, serif; color:#f4e3c1; margin:0; }
    header.topbar nav a{ color:#f4e3c1; text-decoration:none; margin-left:12px; font-weight:600; }

    h2{ color:#f4e3c1; font-family:Georgia, serif; margin-bottom:12px; }

    .card, .prod-card{
      background: rgba(37,26,21,.88);
      padding:16px;
      border-radius:12px;
      border:1px solid rgba(255,255,255,.10);
      transition:.2s;
    }
    .card:hover, .prod-card:hover{
      background: rgba(37,26,21,.95);
      transform: translateY(-2px);
    }

    .prod-card img{
      width:100%;
      height:160px;
      object-fit:cover;
      border-radius:10px;
      margin-bottom:10px;
    }

    .btn-sm{
      display:inline-block;
      margin-top:10px;
      padding:8px 16px;
      background:#6b4226;
      color:#f8f7f4;
      text-decoration:none;
      border-radius:8px;
      font-weight:600;
      transition:.2s;
    }
    .btn-sm:hover{ background:#55331c; }

  </style>
</head>
<body>
<header class="topbar">
  <h1>☕ Cafetería</h1>
  <nav>
    <a href="catalogo_productos.php">Catálogo</a>
    <?php if ($u['rol']==='admin'): ?><a href="panel_admin.php">Admin</a><?php endif; ?>
    <a class="logout" href="../controlador/Logout.php">Salir</a>
  </nav>
</header>

<main class="wrap">
  <h2>¡Bienvenido, <?= htmlspecialchars($u['nombre']) ?>!</h2>
  <p>Rol: <strong><?= htmlspecialchars($u['rol']) ?></strong></p>

  <section class="grid mt-2">
    <a class="card" href="catalogo_productos.php">
      <h3>Ver catálogo completo</h3>
      <p>Explora todas las bebidas y snacks</p>
    </a>

    <?php if ($u['rol']==='admin'): ?>
      <a class="card" href="panel_admin.php">
        <h3>Panel de administrador</h3>
        <p>Gestiona productos y precios</p>
      </a>
    <?php endif; ?>
  </section>

  <h3 class="mt-3">Novedades (últimos 6)</h3>

  <section class="grid mt-1">
    <?php if (!$productos): ?>
      <p>Aún no hay productos activos.</p>
    <?php else: ?>
      <?php foreach ($productos as $p): ?>
        <?php $img = img_url_resolver($p['imagen_url'] ?? '', $p['id']); ?>
        <article class="prod-card">
          <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
          <h3><?= htmlspecialchars($p['nombre']) ?></h3>
          <p><?= htmlspecialchars($p['categoria'] ?? '') ?></p>
          <strong>$<?= number_format((float)$p['precio'],2) ?></strong>
          <a class="btn-sm" href="catalogo_productos.php">Ver en catálogo</a>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

</main>
</body>
</html>
