<?php
require_once __DIR__ . '/../config/conexion.php';
session_start();

// Verificar que sea empleado
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'empleado'){
    header('Location: login.php');
    exit;
}

$conexion = Conexion::conectar();
$mensaje = '';

// Guardar o actualizar producto
if(isset($_POST['guardar'])){
    $nombre = trim($_POST['nombre']);
    $stock  = (int)$_POST['stock'];

    if($nombre !== ''){
        // Verificar si existe
        $stmt = $conexion->prepare("SELECT id FROM productos WHERE nombre=? LIMIT 1");
        $stmt->bind_param('s', $nombre);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0){
            // Actualizar stock
            $stmt->close();
            $upd = $conexion->prepare("UPDATE productos SET stock=? WHERE nombre=?");
            $upd->bind_param('is', $stock, $nombre);
            $upd->execute();
            $upd->close();
            $mensaje = "Stock actualizado correctamente.";
        } else {
            // Insertar nuevo producto
            $stmt->close();
            $ins = $conexion->prepare("INSERT INTO productos(nombre, stock) VALUES(?, ?)");
            $ins->bind_param('si', $nombre, $stock);
            $ins->execute();
            $ins->close();
            $mensaje = "Producto agregado correctamente.";
        }
    } else {
        $mensaje = "El nombre del producto no puede estar vacío.";
    }
}

// Obtener productos
$query = "SELECT id, nombre AS nombre_producto, stock FROM productos ORDER BY nombre ASC";
$result = $conexion->query($query);

$productos = [];
if($result){
    while($row = $result->fetch_assoc()){
        $productos[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Inventario · Panel Empleado</title>
  <link rel="stylesheet" href="../assets/estilos.css">
  <style>
    body{ background:#1b130f url("../assets/fondo_cafe.jpg") center/cover fixed no-repeat; color:#f8f7f4; font-family: 'Segoe UI', Roboto, Inter, system-ui, -apple-system, sans-serif; margin:0; }
    .overlay{ position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:-1; }
    .wrap{ max-width:1100px; margin:18px auto; padding:0 12px; }
    header.topbar{ background: rgba(30,20,15,0.85); border-bottom:1px solid rgba(255,255,255,.08); border-radius:8px; padding:12px 20px; display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; box-shadow:0 6px 20px rgba(0,0,0,.45);}
    header.topbar h1{ font-family: Georgia, serif; color:#f4e3c1; margin:0; }
    header.topbar nav a{ color:#f4e3c1; text-decoration:none; margin-left:12px; font-weight:600; }

    h2{ color:#f4e3c1; font-family:Georgia, serif; margin-bottom:12px; }

    form{ background: rgba(37,26,21,.88); padding:16px; border-radius:12px; display:flex; flex-wrap:wrap; gap:12px; margin-bottom:20px; border:1px solid rgba(255,255,255,.10);}
    form label{ display:block; font-weight:600; margin-bottom:4px; }
    form input{ padding:6px 10px; border-radius:6px; border:1px solid rgba(255,255,255,.3); background:#2a1e16; color:#f8f7f4; }
    form button{ background:#6b4226; color:#f8f7f4; padding:8px 16px; border:none; border-radius:8px; cursor:pointer; transition:.2s; font-weight:600; }
    form button:hover{ background:#55331c; }

    .mensaje{ background: rgba(16,185,129,.18); color:#d1fae5; padding:10px 12px; border-radius:8px; margin-bottom:16px; font-weight:600; }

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
    <h1>📦 Inventario de Productos</h1>
    <nav>
      <a href="panel_empleado.php">🏠 Volver al panel</a>
    </nav>
  </header>

  <?php if($mensaje): ?>
    <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
  <?php endif; ?>

  <!-- Formulario de agregar/actualizar -->
  <form method="post" action="">
    <div>
      <label for="nombre">Nombre del producto:</label>
      <input type="text" name="nombre" id="nombre" required>
    </div>
    <div>
      <label for="stock">Stock:</label>
      <input type="number" name="stock" id="stock" min="0" required>
    </div>
    <div>
      <button type="submit" name="guardar">Guardar</button>
    </div>
  </form>

  <h2>Listado de Productos</h2>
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
        <?php if(empty($productos)): ?>
          <tr>
            <td colspan="3" style="text-align:center;">No hay productos registrados.</td>
          </tr>
        <?php else: ?>
          <?php foreach($productos as $p): ?>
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
