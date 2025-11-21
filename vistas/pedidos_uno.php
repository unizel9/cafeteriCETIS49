<?php
// vistas/pedidos_uno.php
require_once __DIR__ . '/../config/conexion.php';
session_start();

// Verificar rol empleado
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'empleado'){
    header('Location: login.php');
    exit;
}

$conexion = Conexion::conectar();

// Obtener pedidos (últimos 200)
$sql = "SELECT p.* FROM pedidos p ORDER BY p.id DESC LIMIT 200";
$stmt = $conexion->prepare($sql);
if (!$stmt) die('Error en la consulta: ' . $conexion->error);
$stmt->execute();
$result  = $stmt->get_result();
$pedidos = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Pedidos | Empleado</title>
<link rel="stylesheet" href="../assets/estilos.css">
<style>
body{ background:#1b130f url("../assets/fondo_cafe.jpg") center/cover fixed no-repeat; color:#f8f7f4; font-family:'Segoe UI', Roboto, Inter, system-ui, -apple-system, sans-serif; margin:0; }
.overlay{ position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:-1; }
.wrap{ max-width:1100px; margin:18px auto; padding:0 12px; }
.topbar{ background: rgba(30,20,15,0.85); border-bottom:1px solid rgba(255,255,255,.08); border-radius:8px; padding:12px 20px; display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; box-shadow:0 6px 20px rgba(0,0,0,.45);}
.topbar h1{ font-family: Georgia, serif; color:#f4e3c1; margin:0; }
.topbar nav a{ color:#f4e3c1; text-decoration:none; margin-left:12px; font-weight:600; }
h2{ color:#f4e3c1; font-family:Georgia, serif; margin-bottom:12px; }
table{ width:100%; border-collapse:collapse; border-radius:12px; overflow:hidden; background: rgba(37,26,21,.88);}
th, td{ padding:10px 12px; border:1px solid rgba(255,255,255,.06); text-align:left; }
th{ background: rgba(107,66,38,.9); color:#f8f7f4; }
tr:hover{ background: rgba(37,26,21,.6); }
select, button{ padding:6px 10px; border-radius:8px; border:none; margin:2px; font-family:inherit; font-size:0.9rem; }
button{ cursor:pointer; background:#d4a574; color:#1b130f; transition:0.2s; }
button:hover{ background:#f4e3c1; }
#detalleModal{ display:none; position:fixed; inset:10% 10% 10% 10%; background:rgba(37,26,21,.95); color:#f8f7f4; padding:16px; border-radius:8px; overflow:auto; box-shadow:0 8px 26px rgba(0,0,0,.6); }
#detalleModal button{ background:#ef4444; color:#fff; margin-bottom:12px; }
</style>
</head>
<body>
<div class="overlay"></div>

<div class="wrap">
  <header class="topbar">
    <h1>🧾 Pedidos</h1>
    <nav><a href="panel_empleado.php">🏠 Volver al panel</a></nav>
  </header>

  <h2>Listado de pedidos (últimos 200)</h2>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Control</th>
          <th>Alumno</th>
          <th>Fecha</th>
          <th>Total</th>
          <th>Estado</th>
          <th>Surtido</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($pedidos)): ?>
        <tr>
          <td colspan="8" style="text-align:center; padding:12px;">No hay pedidos registrados.</td>
        </tr>
        <?php else: ?>
        <?php foreach($pedidos as $p): ?>
        <tr>
          <td><?= (int)$p['id'] ?></td>
          <td><?= htmlspecialchars($p['numero_control'] ?? '-') ?></td>
          <td><?= htmlspecialchars($p['nombre'] ?? $p['nombre_cliente'] ?? '-') ?></td>
          <td><?= htmlspecialchars($p['fecha'] ?? $p['fecha_pedido'] ?? '') ?></td>
          <td>$<?= number_format((float)$p['total'],2) ?></td>
          <td id="estado-<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['estado']) ?></td>
          <td id="surtido-<?= (int)$p['id'] ?>"><?= ((int)($p['surtido'] ?? 0)===1?'Sí':'No') ?></td>
          <td>
            <select id="select-estado-<?= (int)$p['id'] ?>">
              <option value="pendiente_pago" <?= ($p['estado']==='pendiente_pago'?'selected':'') ?>>Pendiente pago</option>
              <option value="espera" <?= ($p['estado']==='espera'?'selected':'') ?>>En espera</option>
              <option value="preparando" <?= ($p['estado']==='preparando'?'selected':'') ?>>Preparando</option>
              <option value="listo" <?= ($p['estado']==='listo'?'selected':'') ?>>Listo</option>
              <option value="entregado" <?= ($p['estado']==='entregado'?'selected':'') ?>>Entregado</option>
              <option value="cancelado" <?= ($p['estado']==='cancelado'?'selected':'') ?>>Cancelado</option>
            </select>
            <label style="margin-left:8px">Surtido
              <select id="select-surtido-<?= (int)$p['id'] ?>">
                <option value="1" <?= ((int)($p['surtido']??0)===1?'selected':'') ?>>Sí</option>
                <option value="0" <?= ((int)($p['surtido']??0)===0?'selected':'') ?>>No</option>
              </select>
            </label>
            <button onclick="updatePedido(<?= (int)$p['id'] ?>)">Guardar</button>

            <button onclick="enviarAlerta(<?= (int)$p['id'] ?>)">Alertar alumno</button>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div id="detalleModal">
    <button onclick="document.getElementById('detalleModal').style.display='none'">Cerrar</button>
    <div id="detalleContenido"></div>
  </div>
</div>

<script>
async function updatePedido(id){
  const estado  = document.getElementById('select-estado-'+id).value;
  const surtido = document.getElementById('select-surtido-'+id).value;
  const fd = new FormData();
  fd.append('accion','actualizar');
  fd.append('id', id);
  fd.append('estado', estado);
  fd.append('surtido', surtido);

  const res = await fetch('../controlador/PedidoController.php',{method:'POST', body:fd});
  const j = await res.json();
  if(j.ok){
    document.getElementById('estado-'+id).textContent  = estado;
    document.getElementById('surtido-'+id).textContent = (surtido==1?'Sí':'No');
    alert('Pedido actualizado');
  } else { alert('Error: '+(j.msg||'')); }
}

async function verDetalle(id){
  const res = await fetch('../controlador/PedidoController.php?accion=detalle&id='+id);
  const j = await res.json();
  if(j.ok){
    let html = '<h3>Detalle pedido #' + id + '</h3><ul>';
    j.items.forEach(it=> html += `<li>${it.cantidad} x ${it.nombre_producto} - $${it.precio}</li>`);
    html += '</ul>';
    document.getElementById('detalleContenido').innerHTML = html;
    document.getElementById('detalleModal').style.display='block';
  } else { alert('No hay detalle'); }
}

async function enviarAlerta(id){
  const res = await fetch('../controlador/PedidoController.php',{
    method:'POST',
    body:(new URLSearchParams({accion:'alerta', id}))
  });
  const j = await res.json();
  if(j.ok) alert('Alerta enviada');
  else alert('Error: '+(j.msg||''));
}
</script>
</body>
</html>
