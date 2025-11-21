<?php
require_once __DIR__ . '/../modelo/Usuario.php';
require_once __DIR__ . '/../modelo/Pedido.php';
Usuario::exigirRol(['admin']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$m = new Pedido();
$p = $m->buscar($id);
if (!$p) {
  header('Location: pedidos_admin.php?error=' . urlencode('Pedido no encontrado'));
  exit;
}
$items = $m->items($id);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Pedido #<?= (int)$p['id'] ?> | Admin</title>
<link rel="stylesheet" href="../assets/estilos.css" />

<style>
  body{
    background:#1b130f url("../assets/fondo_cafe.jpg") center/cover fixed no-repeat;
    color:#f8f7f4;
    font-family: 'Segoe UI', Roboto, Inter, system-ui;
  }
  .overlay{ position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:-1; }

  .topbar{
    background: rgba(30,20,15,.85) !important;
    border-bottom:1px solid rgba(255,255,255,.08);
    box-shadow: 0 6px 20px rgba(0,0,0,.45);
    padding:12px 20px;
  }
  .topbar h1{
    font-family: Georgia, serif;
    color:#f4e3c1;
    margin:0;
  }
  .topbar nav a{
    color:#f4e3c1;
    margin-left:14px;
    text-decoration:none;
    padding:6px 10px;
    border-radius:6px;
  }
  .topbar nav a:hover{
    background:rgba(255,255,255,.08);
  }

  .wrap{ max-width:900px; margin:auto; }

  .card{
    background: rgba(37,26,21,.9);
    border:1px solid rgba(255,255,255,.10);
    border-radius:16px;
    padding:18px;
    margin-bottom:14px;
    box-shadow: 0 10px 30px rgba(0,0,0,.45);
  }

  h3{
    margin-top:0;
    color:#f4e3c1;
    font-family:Georgia, serif;
  }

  .tabla{
    width:100%;
    border-collapse:collapse;
    color:#fff;
  }

  .tabla thead th{
    background: rgba(244,227,193,.08);
    color:#f4e3c1;
    padding:10px;
    border-bottom:1px solid rgba(255,255,255,.12);
  }

  .tabla tbody td{
    padding:10px;
    border-bottom:1px solid rgba(255,255,255,.06);
  }

  .tabla tbody tr:hover{
    background:rgba(255,255,255,.05);
  }

  .right{text-align:right;}
  .muted{color:#ccc;}
</style>
</head>
<body>
<div class="overlay"></div>

<header class="topbar">
  <h1>Pedido #<?= (int)$p['id'] ?></h1>
  <nav>
    <a href="pedidos_admin.php">Volver a ventas</a>
  </nav>
</header>

<main class="wrap">
  <div class="card">
    <h3>Datos del cliente</h3>
    <p><strong><?= htmlspecialchars($p['nombre_cliente']) ?></strong></p>
    <p class="muted"><?= htmlspecialchars($p['email'] ?: '-') ?> · <?= htmlspecialchars($p['telefono'] ?: '-') ?></p>
    <p>Estado: <strong><?= htmlspecialchars(ucfirst($p['estado'])) ?></strong></p>
    <p>Fecha: <span class="muted"><?= htmlspecialchars($p['creado_en']) ?></span></p>
  </div>

  <div class="card">
    <h3>Productos</h3>
    <table class="tabla">
      <thead>
        <tr>
          <th>Producto</th>
          <th class="right">Precio</th>
          <th class="right">Cantidad</th>
          <th class="right">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
        <tr>
          <td><?= htmlspecialchars($it['nombre']) ?></td>
          <td class="right">$<?= number_format((float)$it['precio'],2) ?></td>
          <td class="right"><?= (int)$it['cantidad'] ?></td>
          <td class="right">$<?= number_format((float)$it['subtotal'],2) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
          <td colspan="3" class="right"><strong>Total</strong></td>
          <td class="right"><strong>$<?= number_format((float)$p['total'],2) ?></strong></td>
        </tr>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>

