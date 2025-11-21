<?php
require_once __DIR__ . '/../config/conexion.php';
$conexion = Conexion::conectar();

// Productos vendidos últimos 30 días
$sql = "
    SELECT 
        p.id AS id_producto,
        p.nombre AS nombre_producto,
        SUM(d.cantidad) AS cantidad,
        DATE(pd.creado_en) AS fecha
    FROM detalle_pedido d
    JOIN pedidos pd ON pd.id = d.pedido_id
    JOIN productos p ON p.id = d.producto_id
    WHERE pd.creado_en >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY p.id, DATE(pd.creado_en)
    ORDER BY fecha DESC, cantidad DESC
";

$stmt = $conexion->prepare($sql);
if (!$stmt) die("Error en la consulta: " . $conexion->error);
$stmt->execute();
$result = $stmt->get_result();

$rows = [];
while ($fila = $result->fetch_assoc()) $rows[] = $fila;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Productos por día | Empleado</title>
<link rel="stylesheet" href="../assets/estilos.css">
<style>
body{ background:#1b130f url("../assets/fondo_cafe.jpg") center/cover fixed no-repeat; color:#f8f7f4; font-family:'Segoe UI', Roboto, Inter, system-ui, -apple-system, sans-serif; margin:0; }
.overlay{ position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:-1; }
.wrap{ max-width:1100px; margin:18px auto; padding:0 12px; }
.topbar{ background: rgba(30,20,15,0.85); border-bottom:1px solid rgba(255,255,255,.08); border-radius:8px; padding:12px 20px; display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; box-shadow:0 6px 20px rgba(0,0,0,.45);}
.topbar h1{ font-family: Georgia, serif; color:#f4e3c1; margin:0; }
.topbar nav a{ color:#f4e3c1; text-decoration:none; margin-left:12px; font-weight:600; }
h2{ color:#f4e3c1; font-family:Georgia, serif; margin-bottom:8px; }
p.muted{ color:#d4a574; margin-bottom:16px; }
table{ width:100%; border-collapse:collapse; border-radius:12px; overflow:hidden; background: rgba(37,26,21,.88);}
th, td{ padding:10px 12px; border:1px solid rgba(255,255,255,.06); text-align:left; }
th{ background: rgba(107,66,38,.9); color:#f8f7f4; }
tr:hover{ background: rgba(37,26,21,.6); }
</style>
</head>
<body>
<div class="overlay"></div>

<div class="wrap">
<header class="topbar">
  <h1>📅 Productos por día</h1>
  <nav><a href="panel_empleado.php">🏠 Volver al panel</a></nav>
</header>

<h2>Productos vendidos en los últimos 30 días</h2>
<p class="muted">Reporte generado automáticamente según el historial.</p>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Fecha</th>
        <th>Producto</th>
        <th>Cantidad</th>
      </tr>
    </thead>
    <tbody>
      <?php if(empty($rows)): ?>
      <tr>
        <td colspan="3" class="muted" style="text-align:center; padding:12px;">No hay registros recientes.</td>
      </tr>
      <?php else: ?>
      <?php foreach($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['fecha']) ?></td>
        <td><?= htmlspecialchars($r['nombre_producto']) ?></td>
        <td><?= (int)$r['cantidad'] ?></td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</div>
</body>
</html>
