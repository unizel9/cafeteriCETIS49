<?php
// panel_empleado.php
session_start();

require_once __DIR__ . '/../modelo/Usuario.php';
require_once __DIR__ . '/../modelo/Producto.php';
require_once __DIR__ . '/../modelo/Pedido.php';
require_once __DIR__ . '/../modelo/Estadisticas.php';
require_once __DIR__ . '/../config/Conexion.php';

// Verificar que sea empleado
Usuario::exigirRol(['empleado']);
$usuario = $_SESSION['usuario'];

// --- Productos ---
$mProducto = new Producto();
$q   = trim($_GET['q'] ?? '');
$cat = trim($_GET['cat'] ?? '');
$productos = $mProducto->listar($q ?: null, $cat ?: null);
$categorias = $mProducto->categorias();

$totalProductos   = count($productos);
$activosProductos = 0;
foreach ($productos as $r) {
    if ((int)$r['activo'] === 1) $activosProductos++;
}

// --- Usuarios ---
$db = Conexion::conectar();
$usuarios = [];
$res = $db->query("SELECT id, nombre, email, rol FROM usuarios ORDER BY id ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) $usuarios[] = $row;
}
$db->close();

// --- Estadísticas ---
$desde = $_GET['desde'] ?? date('Y-m-01');
$hasta = $_GET['hasta'] ?? date('Y-m-d');

// Total ventas en rango usando 'creado_en'
$totalVentasRango = Estadisticas::totalVentasPorFecha($desde, $hasta);

// Métricas de hoy
$totalPedidosHoy = 0;
$totalHoy = 0.0;
$dbHoy = Conexion::conectar();
$stmt = $dbHoy->prepare("SELECT COUNT(*) AS pedidos, SUM(total) AS total FROM pedidos WHERE DATE(creado_en)=?");
$hoy = date('Y-m-d');
$stmt->bind_param('s', $hoy);
$stmt->execute();
$stmt->bind_result($totalPedidosHoy, $totalHoy);
$stmt->fetch();
$stmt->close();
$dbHoy->close();

// Top productos vendidos
$topProductos = [];
$dbTop = Conexion::conectar();
$sqlTop = "SELECT p.nombre, SUM(d.cantidad) AS vendidos
           FROM detalle_pedido d
           JOIN productos p ON p.id=d.producto_id
           GROUP BY p.id
           ORDER BY vendidos DESC
           LIMIT 5";
$resTop = $dbTop->query($sqlTop);
if ($resTop) while ($row = $resTop->fetch_assoc()) $topProductos[] = $row;
$dbTop->close();

// Helper de imagen
function img_url_resolver(?string $ruta, $id): string {
    $ruta = trim((string)$ruta);
    if ($ruta === '') return 'https://picsum.photos/seed/' . urlencode($id) . '/120/80';
    if (stripos($ruta, 'http') === 0 || strpos($ruta, '/') === 0) return $ruta;
    return '../' . ltrim($ruta, '/');
}

$nombre = $usuario['nombre'] ?? 'Empleado';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Panel Empleado · Cafetería</title>
<link rel="stylesheet" href="../assets/estilos.css">
<style>
body { background:#1b130f url("../assets/fondo_cafe.jpg") center/cover fixed no-repeat; color:#f8f7f4; font-family:'Segoe UI', Roboto, Inter, system-ui; }
.topbar{ background: rgba(30,20,15,0.85); border-bottom:1px solid rgba(255,255,255,.08); box-shadow:0 6px 20px rgba(0,0,0,.45);}
.topbar h1{ color:#f4e3c1; }
.topbar nav a{ color:#f4e3c1 !important; margin-right:12px; }
.wrap{ max-width:1100px; margin:18px auto; }
.card{ background: rgba(37,26,21,.88); border:1px solid rgba(255,255,255,.10); padding:12px; border-radius:12px; margin-bottom:12px; }
.stats{ display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:12px; margin-bottom:12px; }
.stat-card{ background: rgba(37,26,21,.9); border:1px solid rgba(255,255,255,.10); border-radius:14px; padding:14px; box-shadow:0 8px 26px rgba(0,0,0,.4); }
.stat-card h4{ margin:.2rem 0; font-size:1rem; color:#f4e3c1; font-family:Georgia, serif; }
.stat-card .num{ font-size:1.6rem; font-weight:800; color:#d4a574; }
table{ width:100%; border-collapse:collapse; }
th, td{ padding:8px; border:1px solid rgba(255,255,255,.06); }
.thumb{ width:120px; height:80px; object-fit:cover; border-radius:10px; border:1px solid rgba(255,255,255,.15); }
</style>
</head>
<body>

<header class="topbar">
<div style="display:flex; justify-content:space-between; align-items:center; padding:10px 20px;">
    <h1>☕ Panel Empleado</h1>
    <div>
        <span>👤 <?= htmlspecialchars($nombre) ?></span>
        <a href="../controlador/Logout.php" style="color:#f4e3c1; margin-left:12px;">Cerrar sesión</a>
    </div>
</div>
<nav style="padding:0 20px; margin-top:5px;">
    <a href="pedidos_uno.php">🧾 Pedidos</a> |
    <a href="productos_diarios_uno.php">📅 Productos del día</a> |
    <a href="ventas_uno.php">💸 Ventas</a> |
    <a href="inventario_uno.php">📦 Inventario</a> |
    <a href="usuarios_uno.php">👥 Usuarios</a>
</nav>
</header>

<main class="wrap">
<h2>Resumen general</h2>

<div class="stats">
  <div class="stat-card">
    <h4>Total productos</h4>
    <div class="num"><?= (int)$totalProductos ?></div>
  </div>
  <div class="stat-card">
    <h4>Activos</h4>
    <div class="num"><?= (int)$activosProductos ?></div>
  </div>
  <div class="stat-card">
    <h4>Inactivos</h4>
    <div class="num"><?= (int)($totalProductos - $activosProductos) ?></div>
  </div>
  <div class="stat-card">
    <h4>Total ventas (rango)</h4>
    <div class="num">$<?= number_format((float)$totalVentasRango,2) ?></div>
    <div class="small"><?= htmlspecialchars($desde) ?> → <?= htmlspecialchars($hasta) ?></div>
  </div>
  <div class="stat-card">
    <h4>Métricas hoy</h4>
    <div class="small">Pedidos: <?= (int)$totalPedidosHoy ?></div>
    <div class="small">Total: $<?= number_format((float)$totalHoy,2) ?></div>
  </div>
</div>

<div class="card">
<h3>Top productos</h3>
<?php if(empty($topProductos)): ?>
  <div>No hay datos.</div>
<?php else: ?>
  <ol>
  <?php foreach($topProductos as $tp): ?>
    <li><?= htmlspecialchars($tp['nombre']) ?> — <?= (int)$tp['vendidos'] ?></li>
  <?php endforeach; ?>
  </ol>
<?php endif; ?>
</div>

<div class="card">
<h3>Usuarios registrados</h3>
<?php if(empty($usuarios)): ?>
  <div>No hay usuarios.</div>
<?php else: ?>
  <table>
    <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th></tr></thead>
    <tbody>
    <?php foreach($usuarios as $usr): ?>
      <tr>
        <td><?= (int)$usr['id'] ?></td>
        <td><?= htmlspecialchars($usr['nombre']) ?></td>
        <td><?= htmlspecialchars($usr['email']) ?></td>
        <td><?= htmlspecialchars($usr['rol']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
</div>

</main>
</body>
</html>
