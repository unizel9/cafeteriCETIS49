<?php
// vista/panel_admin.php

session_start();

// 1) Verificar login y rol admin
if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['rol'] ?? '') !== 'admin') {
  // si quieres, cambia la ruta según tu login
  header('Location: login.php');
  exit;
}

$u = $_SESSION['usuario'];

// 2) Cargar modelo de productos (NO controladores)
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../modelo/Producto.php';

// Instancia del modelo
$m = new Producto();

// filtros simples (opcional)
$q   = trim($_GET['q'] ?? '');
$cat = trim($_GET['cat'] ?? '');
$rows = $m->listar($q ?: null, $cat ?: null);
$cats = $m->categorias();

$ok    = $_GET['ok'] ?? '';
$error = $_GET['error'] ?? '';

$total    = count($rows);
$activos  = 0;
foreach ($rows as $r) { if ((int)$r['activo'] === 1) $activos++; }

// helper imagen
function img_url_resolver(?string $ruta, $id): string {
  $ruta = trim((string)$ruta);
  if ($ruta === '') return 'https://picsum.photos/seed/' . urlencode($id) . '/120/80';
  if (stripos($ruta, 'http') === 0 || strpos($ruta, '/') === 0) return $ruta;
  return '../' . ltrim($ruta, '/');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin | Cafetería</title>
<link rel="stylesheet" href="../assets/estilos.css" />
<style>
  /* ===== Tema cafetería (único) ===== */
  body{
    background: #1b130f url("../assets/fondo_cafe.jpg") center/cover fixed no-repeat;
    color:#f8f7f4;
    font-family: 'Segoe UI', Roboto, Inter, system-ui, -apple-system, sans-serif;
  }
  .overlay{ position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:-1; }

  .topbar{
    background: rgba(30,20,15,0.85) !important;
    border-bottom: 1px solid rgba(255,255,255,.08);
    box-shadow: 0 6px 20px rgba(0,0,0,.45);
  }
  .topbar h1{ font-family: Georgia, serif; color:#f4e3c1; letter-spacing:.5px; }
  .topbar nav a{ color:#f4e3c1 !important; }
  .topbar nav a:hover{ background: rgba(255,255,255,.08) !important; }

  .wrap{ max-width:1100px; }

  /* Resumen de métricas */
  .stats{ display:grid; grid-template-columns: repeat(auto-fit,minmax(180px,1fr)); gap:12px; margin:12px 0 4px; }
  .stat-card{
    background: rgba(37,26,21,.9);
    border:1px solid rgba(255,255,255,.10);
    border-radius:14px; padding:14px;
    box-shadow: 0 8px 26px rgba(0,0,0,.4);
  }
  .stat-card h4{ margin:.2rem 0; font-size:1.0rem; color:#f4e3c1; font-family:Georgia, serif; }
  .stat-card .num{ font-size:1.6rem; font-weight:800; color:#d4a574; }

  /* Tarjeta filtros */
  .card{
    background: rgba(37,26,21,.88) !important;
    border:1px solid rgba(255,255,255,.10) !important;
    box-shadow: 0 10px 30px rgba(0,0,0,.45) !important;
  }

  /* Tabla */
  .tabla{ border-color: rgba(255,255,255,.12); }
  .tabla thead th{
    background: linear-gradient(to bottom, rgba(244,227,193,.06), rgba(244,227,193,.02));
    color:#f4e3c1;
    border-bottom:1px solid rgba(255,255,255,.12);
  }
  .tabla tbody tr{ transition: background .18s ease, transform .12s ease; }
  .tabla tbody tr:hover{ background: rgba(255,255,255,.05); transform: translateY(-1px); }
  .thumb{ width:120px; height:80px; object-fit:cover; border-radius:10px; border:1px solid rgba(255,255,255,.15); }

  /* Chips de estado */
  .chip{
    display:inline-block; padding:4px 10px; border-radius:999px; font-size:.85rem;
    border:1px solid rgba(255,255,255,.18);
  }
  .chip.on{ background: rgba(16,185,129,.18); color:#d1fae5; }
  .chip.off{ background: rgba(239,68,68,.16); color:#fecaca; }

  /* Botones pequeños y acciones */
  .actions form{ display:inline; }
  .btn-sm{ padding:6px 10px; border-radius:8px; margin:2px 2px; }
  .btn-sm.danger{ background:#ef4444; color:#fff; }
  .btn-sm.alt{ border:1px solid #d4a574; color:#f4e3c1; background:transparent; }
  .btn-sm.alt:hover{ background: rgba(212,165,116,.2); }

  /* Inputs oscuros */
  input, select{
    background: rgba(255,255,255,.10);
    border:1px solid rgba(255,255,255,.20);
    color:#fff;
  }
  input::placeholder{ color:#c6b8a6; }

  /* Título seccion */
  h2{ color:#f4e3c1; font-family:Georgia, serif; letter-spacing:.3px; margin-bottom:10px; }

  /* Responsive: apilar acciones */
  @media (max-width: 720px){
    td.actions{ white-space: normal !important; }
  }
</style>
</head>
<body>
<div class="overlay"></div>

<header class="topbar">
  <h1>Administración</h1>
  <nav>
    <a href="panel_inicio.php">Inicio</a>
    <a href="catalogo_productos.php">Catálogo</a>
    <a href="producto_subir.php">+ Nuevo producto</a>
    <a href="pedidos_admin.php">Ventas</a>
    <a class="logout" href="../controlador/Logout.php">Salir</a>
  </nav>
</header>

<main class="wrap">
  <h2>Gestión de productos</h2>

  <?php if ($ok): ?><div class="alert ok"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <!-- Resumen -->
  <div class="stats">
    <div class="stat-card">
      <h4>Total de productos</h4>
      <div class="num"><?= (int)$total ?></div>
    </div>
    <div class="stat-card">
      <h4>Activos</h4>
      <div class="num"><?= (int)$activos ?></div>
    </div>
    <div class="stat-card">
      <h4>Inactivos</h4>
      <div class="num"><?= (int)($total - $activos) ?></div>
    </div>
  </div>

  <!-- Filtros -->
  <form class="card" method="GET">
    <div class="grid2">
      <div>
        <label for="q">Buscar</label>
        <input id="q" name="q" type="search" placeholder="Nombre o categoría..." value="<?= htmlspecialchars($q) ?>" autofocus>
      </div>
      <div>
        <label for="cat">Categoría</label>
        <select id="cat" name="cat">
          <option value="">Todas</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= htmlspecialchars($c) ?>" <?= $cat===$c?'selected':''; ?>><?= htmlspecialchars($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <button type="submit">Filtrar</button>
    <a href="panel_admin.php" class="btn-outline" style="margin-left:8px;">Limpiar</a>
    <a href="producto_subir.php" class="btn" style="margin-left:8px;">+ Nuevo producto</a>
  </form>

  <!-- Tabla de productos -->
  <div class="card" style="margin-top:12px;">
    <table class="tabla">
      <thead>
        <tr>
          <th>ID</th>
          <th>Imagen</th>
          <th>Producto</th>
          <th>Categoría</th>
          <th>Precio</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="7" class="muted">Sin resultados.</td></tr>
      <?php else: ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td>
              <img class="thumb" src="<?= htmlspecialchars(img_url_resolver($r['imagen_url'] ?? '', $r['id'])) ?>" alt="img">
            </td>
            <td><?= htmlspecialchars($r['nombre']) ?></td>
            <td><?= htmlspecialchars($r['categoria'] ?? '') ?></td>
            <td>$<?= number_format((float)$r['precio'], 2) ?></td>
            <td>
              <?php if ((int)$r['activo'] === 1): ?>
                <span class="chip on">Activo</span>
              <?php else: ?>
                <span class="chip off">Inactivo</span>
              <?php endif; ?>
            </td>
            <td class="actions" style="white-space:nowrap;">
              <a class="btn-sm alt" href="producto_editar.php?id=<?= (int)$r['id'] ?>">Editar</a>

              <form action="../controlador/ProductoController.php" method="POST" onsubmit="return confirm('¿Eliminar este producto?')">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <button class="btn-sm danger" type="submit">Eliminar</button>
              </form>

              <?php if ((int)$r['activo'] === 1): ?>
                <form action="../controlador/ProductoController.php" method="POST" style="display:inline;">
                  <input type="hidden" name="accion" value="desactivar">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <button class="btn-sm" type="submit">Desactivar</button>
                </form>
              <?php else: ?>
                <form action="../controlador/ProductoController.php" method="POST" style="display:inline;">
                  <input type="hidden" name="accion" value="activar">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <button class="btn-sm" type="submit">Activar</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>
