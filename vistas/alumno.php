<?php
// alumno.php
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Alumno · Cafetería</title>
<link rel="stylesheet" href="assets/estilos.css"></head><body>
<header class="topbar"><h1>Panel Alumno</h1><nav><a href="catalogo_productos.php">Catálogo</a></nav></header>
<main class="wrap">
  <h2>Datos del alumno</h2>
  <label>Número de control: <input id="numControl" maxlength="14"></label>
  <button onclick="buscar()">Buscar</button>

  <div id="datos" style="margin-top:12px; display:none;">
    <p>Nombre: <span id="nombre"></span></p>
    <p>Grado: <span id="grado"></span> - Grupo: <span id="grupo"></span></p>
    <p>Especialidad: <span id="esp"></span></p>
  </div>

  <h3>Alertas / pedidos</h3>
  <div id="alertas"></div>
</main>

<script>
async function buscar(){
  const nc = document.getElementById('numControl').value.trim();
  if(!/^\d{1,14}$/.test(nc)){ alert('Ingresa número de control válido'); return; }
  const res = await fetch('controlador/AlumnoController.php?accion=buscar&numero_control='+encodeURIComponent(nc));
  const j = await res.json();
  if(j.ok){
    document.getElementById('datos').style.display='block';
    document.getElementById('nombre').textContent = j.usuario.nombre||'';
    document.getElementById('grado').textContent = j.usuario.grado||'';
    document.getElementById('grupo').textContent = j.usuario.grupo||'';
    document.getElementById('esp').textContent = j.usuario.especialidad||'';

    // mostrar alertas (pedidos listos)
    let html = '';
    (j.pedidos_listos || []).forEach(p => {
      html += `<div style="border:1px solid #ccc;padding:8px;margin:6px 0;">
        Pedido #${p.id} - ${p.fecha_pedido} - ${p.estado}
        <button onclick="marcarPagado(${p.id})">Voy a pagarlo</button>
      </div>`;
    });
    document.getElementById('alertas').innerHTML = html || '<p>No hay pedidos listos.</p>';
  } else {
    alert('No encontrado. Puedes registrarte en la ventana de cafetería.');
  }
}

async function marcarPagado(id){
  await fetch('controlador/PedidoController.php', {
    method:'POST', body: new URLSearchParams({accion:'marcar_pago', id})
  });
  alert('Notificación enviada al empleado para confirmar pago.');
}
</script>
</body></html>
