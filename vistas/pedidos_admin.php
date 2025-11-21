<?php
require_once __DIR__ . '/../modelo/Usuario.php';
require_once __DIR__ . '/../modelo/Pedido.php';
Usuario::exigirRol(['admin']);

$u = $_SESSION['usuario'];
$m = new Pedido();

$estado = trim($_GET['estado'] ?? '');
$rows = $m->listar($estado ?: null);

$ok = $_GET['ok'] ?? '';
$error = $_GET['error'] ?? '';

// Stats por estado
$stats = ['nuevo'=>0,'preparacion'=>0,'listo'=>0,'entregado'=>0,'cancelado'=>0];
$total = 0;
foreach ($rows as $r) {
  $total++;
  $e = $r['estado'] ?: 'nuevo';
  if (isset($stats[$e])) $stats[$e]++;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Ventas | Admin</title>
<link rel="stylesheet" href="../assets/estilos.css" />
<style>
  /* ===== Tema cafetería ===== */
  body{
    background:#1b130f url("../assets/fondo_cafe.jpg") center/cover fixed no-repeat;
    color:#f8f7f4;
    font-family: 'Segoe UI', Roboto, Inter, system-ui, -apple-system, sans-serif;
  }
  .overlay{ position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:-1; }

  .topbar{
    background: rgba(30,20,15,.85) !important;
    border-bottom:1px solid rgba(255,255,255,.08);
    box-shadow: 0 6px 20px rgba(0,0,0,.45);
  }
  .topbar h1{ font-family: Georgia, serif; color:#f4e3c1; letter-spacing:.5px; }
  .topbar nav a{ color:#f4e3c1 !important; }
  .topbar nav a:hover{ background: rgba(255,255,255,.08) !important; }

  .wrap{ max-width:1100px; }

  /* Tarjetas base */
  .card{
    background: rgba(37,26,21,.9) !important;
    border:1px solid rgba(255,255,255,.10) !important;
    border-radius:16px;
    box-shadow: 0 10px 30px rgba(0,0,0,.45) !important;
  }

  /* Resumen */
  .stats{ display:grid; grid-template-columns: repeat(auto-fit,minmax(180px,1fr)); gap:12px; margin:12px 0 6px; }
  .stat{
    padding:14px; border-radius:14px; border:1px solid rgba(255,255,255,.12);
    background: rgba(255,255,255,.02);
  }
  .stat h4{ margin:.2rem 0; font-size:1rem; color:#f4e3c1; font-family:Georgia, serif; }
  .stat .num{ font-size:1.6rem; font-weight:800; }
  .s-nuevo .num{ color:#93c5fd; }       /* azul claro */
  .s-preparacion .num{ color:#fbbf24; } /* ámbar */
  .s-listo .num{ color:#34d399; }       /* verde */
  .s-entregado .num{ color:#86efac; }   /* verde claro */
  .s-cancelado .num{ color:#fca5a5; }   /* rojo claro */

  /* Tabla */
  .tabla{ border-color: rgba(255,255,255,.12); }
  .tabla thead th{
    background: linear-gradient(to bottom, rgba(244,227,193,.06), rgba(244,227,193,.02));
    color:#f4e3c1; border-bottom:1px solid rgba(255,255,255,.12);
  }
  .tabla tbody tr{ transition: background .18s ease, transform .12s ease; }
  .tabla tbody tr:hover{ background: rgba(255,255,255,.05); transform: translateY(-1px); }

  /* Badges de estado */
  .estado-badge{
    padding:6px 10px; border-radius:999px; font-size:.85rem;
    border:1px solid rgba(255,255,255,.18); display:inline-block;
  }
  .e-nuevo{ background:rgba(59,130,246,.18); color:#cfe5ff; }
  .e-preparacion{ background:rgba(245,158,11,.18); color:#fde68a; }
  .e-listo{ background:rgba(16,185,129,.18); color:#a7f3d0; }
  .e-entregado{ background:rgba(34,197,94,.22); color:#d1fae5; }
  .e-cancelado{ background:rgba(239,68,68,.18); color:#fecaca; }

  /* Inputs y selects oscuros */
  input, select{
    background: rgba(255,255,255,.10);
    border:1px solid rgba(255,255,255,.20);
    color:#fff;
  }

  .btn-sm{ padding:6px 10px; border-radius:8px; margin:2px; }
  .btn-sm.danger{ background:#ef4444; color:#fff; }
  .btn-sm:hover{ filter:brightness(1.05); }

  h2{ color:#f4e3c1; font-family:Georgia, serif; letter-spacing:.3px; margin-bottom:10px; }
</style>
</head>
<body>
<div class="overlay"></div>

<header class="topbar">
  <h1>Ventas</h1>
  <nav>
    <a href="panel_admin.php">Admin</a>
    <a href="catalogo_productos.php">Catálogo</a>
    <a href="producto_subir.php">+ Nuevo producto</a>
    <a class="logout" href="../controlador/Logout.php">Salir</a>
  </nav>
</header>

<main class="wrap">
  <h2>Pedidos</h2>
  <?php if ($ok): ?><div class="alert ok"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <!-- Resumen -->
  <div class="stats">
    <div class="stat s-nuevo">
      <h4>Nuevos</h4>
      <div class="num"><?= (int)$stats['nuevo'] ?></div>
    </div>
    <div class="stat s-preparacion">
      <h4>En preparación</h4>
      <div class="num"><?= (int)$stats['preparacion'] ?></div>
    </div>
    <div class="stat s-listo">
      <h4>Listos</h4>
      <div class="num"><?= (int)$stats['listo'] ?></div>
    </div>
    <div class="stat s-entregado">
      <h4>Entregados</h4>
      <div class="num"><?= (int)$stats['entregado'] ?></div>
    </div>
    <div class="stat s-cancelado">
      <h4>Cancelados</h4>
      <div class="num"><?= (int)$stats['cancelado'] ?></div>
    </div>
  </div>

  <!-- Filtro por estado -->
  <form class="card" method="GET">
    <label for="estado">Estado</label>
    <select id="estado" name="estado">
      <option value="">Todos</option>
      <?php foreach (['nuevo','preparacion','listo','entregado','cancelado'] as $e): ?>
        <option value="<?= $e ?>" <?= $estado===$e?'selected':''; ?>><?= ucfirst($e) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="mt-1">Filtrar</button>
    <a href="pedidos_admin.php" class="btn-outline" style="margin-left:8px;">Limpiar</a>
  </form>

  <!-- Tabla -->
  <div class="card" style="margin-top:12px;">
    <table class="tabla">
      <thead>
        <tr>
          <th>#</th>
          <th>Cliente</th>
          <th>Contacto</th>
          <th>Total</th>
          <th>Estado</th>
          <th>Fecha</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="7" class="muted">Sin pedidos.</td></tr>
      <?php else: ?>
        <?php foreach ($rows as $r): ?>
          <?php $badge = 'e-'.($r['estado'] ?: 'nuevo'); ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><?= htmlspecialchars($r['nombre_cliente']) ?></td>
            <td class="muted">
              <?= htmlspecialchars($r['email'] ?: '-') ?><br>
              <?= htmlspecialchars($r['telefono'] ?: '-') ?>
            </td>
            <td><strong>$<?= number_format((float)$r['total'],2) ?></strong></td>
            <td><span class="estado-badge <?= $badge ?>"><?= ucfirst($r['estado'] ?: 'nuevo') ?></span></td>
            <td class="muted"><?= htmlspecialchars($r['creado_en']) ?></td>
            <td style="white-space:nowrap;">
              <a class="btn-sm" href="pedido_ver.php?id=<?= (int)$r['id'] ?>">Ver</a>

              <!-- Cambiar estado -->
              <form action="../controlador/PedidosController.php" method="POST" style="display:inline-block;">
                <input type="hidden" name="accion" value="estado">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <select name="estado" class="btn-sm" onchange="this.form.submit()">
                  <?php foreach (['nuevo','preparacion','listo','entregado','cancelado'] as $e): ?>
                    <option value="<?= $e ?>" <?= $r['estado']===$e?'selected':''; ?>><?= ucfirst($e) ?></option>
                  <?php endforeach; ?>
                </select>
              </form>

              <!-- Eliminar -->
              <form action="../controlador/PedidosController.php" method="POST" style="display:inline-block;" onsubmit="return confirm('¿Eliminar pedido #<?= (int)$r['id'] ?>?')">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <button class="btn-sm danger" type="submit">Eliminar</button>
              </form>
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

