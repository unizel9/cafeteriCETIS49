<?php
require_once __DIR__ . '/../config/conexion.php';
$conexion = Conexion::conectar();

// Listado de usuarios (alumnos)
$sql = "
  SELECT 
    id AS numero_control,
    nombre
  FROM usuarios
  ORDER BY id DESC
";
$stmt = $conexion->prepare($sql);
if (!$stmt) die('Error en la consulta de usuarios: ' . $conexion->error);
$stmt->execute();
$result   = $stmt->get_result();
$usuarios = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Usuarios | Empleado</title>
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
button{ padding:6px 10px; border-radius:8px; border:none; cursor:pointer; margin-right:4px; font-weight:600; }
button:hover{ opacity:.85; }
button.bloq{ background:#ef4444; color:#fff; }
button.desbloq{ background:#10b981; color:#fff; }
button.hist{ background:#fbbf24; color:#111; }
#histModal{ display:none; position:fixed; inset:10% 10% 10% 10%; background:#111; color:#fff; padding:16px; border-radius:8px; overflow:auto; z-index:1000; box-shadow:0 6px 20px rgba(0,0,0,.6);}
#histModal button{ background:#f4e3c1; color:#111; margin-bottom:12px; }
</style>
</head>
<body>
<div class="overlay"></div>

<div class="wrap">
<header class="topbar">
  <h1>Usuarios</h1>
  <nav><a href="panel_empleado.php">🏠 Volver al panel</a></nav>
</header>

<h2>Alumnos</h2>

<table>
  <thead>
    <tr>
      <th>Control</th>
      <th>Nombre</th>
      <th>Cancelaciones</th>
      <th>Bloqueado</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php if(empty($usuarios)): ?>
      <tr><td colspan="5" style="text-align:center; padding:12px;">No hay usuarios registrados.</td></tr>
    <?php else: ?>
      <?php foreach($usuarios as $u): 
        $control = htmlspecialchars($u['numero_control']);
        $nombre  = htmlspecialchars($u['nombre']);
        $cancel  = 0;
        $bloq    = false;
      ?>
      <tr>
        <td><?= $control ?></td>
        <td><?= $nombre ?></td>
        <td><?= $cancel ?></td>
        <td><?= $bloq ? 'Sí' : 'No' ?></td>
        <td>
          <button class="hist" onclick="verHistorial('<?= $control ?>')">Historial</button>
          <?php if(!$bloq): ?>
            <button class="bloq" onclick="bloquear('<?= $control ?>')">Bloquear</button>
          <?php else: ?>
            <button class="desbloq" onclick="desbloquear('<?= $control ?>')">Desbloquear</button>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>

<div id="histModal">
  <button onclick="document.getElementById('histModal').style.display='none'">Cerrar</button>
  <div id="histContenido"></div>
</div>

</div>

<script>
async function bloquear(control){
  if(!confirm('¿Bloquear usuario ' + control + '?')) return;
  const res = await fetch('../controlador/AlumnoController.php', {
    method:'POST',
    body: new URLSearchParams({accion:'bloquear', numero_control: control})
  });
  const j = await res.json();
  if(j.ok) location.reload();
  else alert(j.msg || 'Error');
}

async function desbloquear(control){
  const res = await fetch('../controlador/AlumnoController.php', {
    method:'POST',
    body: new URLSearchParams({accion:'desbloquear', numero_control: control})
  });
  const j = await res.json();
  if(j.ok) location.reload();
  else alert(j.msg || 'Error');
}

async function verHistorial(control){
  const res = await fetch('../controlador/AlumnoController.php?accion=historial&numero_control=' + encodeURIComponent(control));
  const j = await res.json();

  if(j.ok){
    let html = `<h3>Historial del alumno ${control}</h3><ul>`;
    j.pedidos.forEach(p => {
      html += `<li>#${p.id} - ${p.fecha_pedido} - ${p.estado} - $${p.total}</li>`;
    });
    html += '</ul>';
    document.getElementById('histContenido').innerHTML = html;
    document.getElementById('histModal').style.display = 'block';
  } 
  else {
    alert('No hay historial');
  }
}
</script>
</body>
</html>
