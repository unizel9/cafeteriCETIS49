<?php
require_once __DIR__ . '/../config/conexion.php';
session_start();

// Verificar rol empleado
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'empleado'){
    header('Location: login.php');
    exit;
}

$conexion = Conexion::conectar();

// --- Ventas ---
$totalPedidos = 0;
$totalVentas  = 0.0;
$hoy = date('Y-m-d');

$stmt = $conexion->prepare("SELECT COUNT(*) AS pedidos, SUM(total) AS total FROM pedidos WHERE DATE(creado_en)=?");
$stmt->bind_param('s', $hoy);
$stmt->execute();
$stmt->bind_result($totalPedidos, $totalVentas);
$stmt->fetch();
$stmt->close();

// --- Productos casi agotados ---
$limiteStock = 5;
$query = "SELECT id, nombre AS nombre_producto, stock FROM productos WHERE stock <= ? ORDER BY stock ASC";
$stmt2 = $conexion->prepare($query);
$stmt2->bind_param('i', $limiteStock);
$stmt2->execute();
$result = $stmt2->get_result();

$productosBajos = [];
while($row = $result->fetch_assoc()){
    $productosBajos[] = $row;
}
$stmt2->close();

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Ventas y Stock · Panel Empleado</title>
<link rel="stylesheet" href="../assets/estilos.css">
<style>
body{ background:#1b130f url("../assets/fondo_cafe.jpg") center/cover fixed no-repeat; color:#f8f7f4; font-family: 'Segoe UI', Roboto, Inter, system-ui, -apple-system, sans-serif; margin:0; }
.overlay{ position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:-1; }
.wrap{ max-width:1100px; margin:18px auto; padding:0 12px; }
header.topbar{ background: rgba(30,20,15,0.85); border-bottom:1px solid rgba(255,255,255,.08); border-radius:8px; padding:12px 20px; display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; box-shadow:0 6px 20px rgba(0,0,0,.45);}
header.topbar h1{ font-family: Georgia, serif; color:#f4e3c1; margin:0; }
header.topbar nav a{ color:#f4e3c1; text-decoration:none; margin-left:12px; font-weight:600; }

h2{ color:#f4e3c1; font-family:Georgia, serif; margin-bottom:12px; }

.stats{ display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:12px; margin-bottom:20px; }
.stat-card{ background: rgba(37,26,21,.9); border:1px solid rgba(255,255,255,.10); border-radius:14px; padding:14px; box-shadow:0 8px 26px rgba(0,0,0,.4);}
.stat-card h4{ margin:.2rem 0; font-size:1rem; color:#f4e3c1; font-family:Georgia, serif; }
.stat-card .num{ font-size:1.6rem; font-weight:800; color:#d4a574; }

.table-wrap{ overflow-x:auto; }
table{ width:100%; border-collapse:collapse; border-radius:12px; overflow:hidden; margin-bottom:20px; }
th, td{ padding:10px 12px; border:1px solid rgba(255,255,255,.06); }
th{ background: rgba(107,66,38,.9); color:#f8f7f4; }
tr:hover{ background: rgba(37,26,21,.6); }
</style>
</head>
<body>
<div class="overlay"></div>

<div class="wrap">
  <header class="topbar">
    <h1>💸 Ventas y Stock</h1>
    <nav>
      <a href="panel_empleado.php">🏠 Volver al panel</a>
    </nav>
  </header>

  <h2>Métricas de hoy (<?= htmlspecialchars($hoy) ?>)</h2>
  <div class="stats">
    <div class="stat-card">
      <h4>Total Pedidos</h4>
      <div class="num"><?= (int)$totalPedidos ?></div>
    </div>
    <div class="stat-card">
      <h4>Total Ventas</h4>
      <div class="num">$<?= number_format((float)$totalVentas,2) ?></div>
    </div>
  </div>

  <h2>Productos casi agotados (stock ≤ <?= $limiteStock ?>)</h2>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Producto</th>
          <th>Stock</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($productosBajos)): ?>
          <tr>
            <td colspan="3" style="text-align:center;">No hay productos con stock bajo.</td>
          </tr>
        <?php else: ?>
          <?php foreach($productosBajos as $p): ?>
            <tr>
              <td><?= (int)$p['id'] ?></td>
              <td><?= htmlspecialchars($p['nombre_producto']) ?></td>
              <td><?= (int)$p['stock'] ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
