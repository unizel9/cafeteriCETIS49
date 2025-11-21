<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$ok = $_GET['ok'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Confirmación | Cafetería</title>
<link rel="stylesheet" href="../assets/estilos.css" />
<style>
  body {
    margin: 0;
    font-family: 'Segoe UI', Roboto, Inter, sans-serif;
    color: #f8f7f4;
    background: #1b130f url("../assets/fondo_cafe.jpg") no-repeat center center fixed;
    background-size: cover;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  .overlay {
    background: rgba(0,0,0,0.55);
    position: fixed;
    inset: 0;
    z-index: -1;
  }

  .topbar {
    background: rgba(30,20,15,0.85);
    border-bottom: 1px solid rgba(255,255,255,0.08);
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .topbar h1 {
    font-family: "Georgia", serif;
    color: #f4e3c1;
    font-size: 1.4rem;
  }

  .topbar nav a {
    color: #f4e3c1;
    text-decoration: none;
    margin-left: 14px;
    padding: 6px 10px;
    border-radius: 8px;
    transition: background .2s;
  }

  .topbar nav a:hover {
    background: rgba(255,255,255,0.1);
  }

  main {
    flex: 1;
    display: grid;
    place-items: center;
    padding: 32px 16px;
  }

  .card {
    background: rgba(37,26,21,0.9);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 16px;
    padding: 28px 24px;
    max-width: 480px;
    text-align: center;
    box-shadow: 0 10px 35px rgba(0,0,0,0.5);
    animation: fadeUp 0.8s ease;
  }

  input {
    width: 90%;
    padding: 8px;
    margin: 6px 0;
    border-radius: 8px;
    border: 1px solid #d4a574;
    background: #2c1f19;
    color: #f4e3c1;
  }

  button {
    background: #d4a574;
    color: #1b130f;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: background .3s;
  }

  button:hover {
    background: #c08c57;
  }

  .muted { color: #c6b8a6; }

  .alert {
    background: rgba(244,63,94,0.15);
    color: #fecaca;
    border: 1px solid rgba(244,63,94,0.3);
    border-radius: 10px;
    text-align: center;
    padding: 10px 14px;
    margin-bottom: 20px;
    font-weight: 600;
  }

  .alert.ok {
    background: rgba(56,189,248,0.12);
    color: #a7f3d0;
    border: 1px solid rgba(56,189,248,0.35);
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  footer {
    text-align: center;
    padding: 16px;
    font-size: 0.9rem;
    color: #bfae98;
  }
</style>
</head>
<body>
<div class="overlay"></div>

<header class="topbar">
  <h1>☕ Pedido recibido</h1>
  <nav>
    <a href="catalogo_publico.php">Volver al catálogo</a>
  </nav>
</header>

<main>
  <div class="wrap">
    <div id="formulario" class="card">
      <h2>Confirmar pedido</h2>
      <p>Por favor, ingresa tu número de control (14 dígitos) y los datos de tu tarjeta.</p>
      <div id="mensajeError" class="alert" style="display:none;"></div>
      <form id="pagoForm">
        <input type="text" id="control" maxlength="14" placeholder="Número de control (14 dígitos)" required />
        <br><hr style="border: 1px solid rgba(255,255,255,0.1); margin: 12px 0;">
        <input type="text" id="nombre" placeholder="Nombre en la tarjeta" required />
        <input type="text" id="numTarjeta" maxlength="16" placeholder="Número de tarjeta" required />
        <input type="text" id="expira" maxlength="5" placeholder="MM/AA" required />
        <input type="text" id="cvv" maxlength="3" placeholder="CVV" required />
        <br>
        <button type="submit">Pagar y confirmar pedido</button>
      </form>
    </div>

    <div id="confirmacion" class="card" style="display:none;">
      <div class="alert ok">Tu pedido ha sido enviado con éxito</div>
      <p>Gracias por tu compra. Tu número de pedido es <strong>#<?= $id ?></strong>.</p>
      <p class="muted">Nos contactaremos contigo cuando esté listo.</p>
      <br>
      <a href="catalogo_publico.php" class="btn-sm" style="border:1px solid #d4a574;color:#f4e3c1;text-decoration:none;padding:8px 16px;border-radius:8px;">Seguir comprando</a>
    </div>
  </div>
</main>

<footer>
  © <?= date('Y') ?> Cafetería · Preparado con ❤️ y buen café
</footer>

<script>
document.getElementById("pagoForm").addEventListener("submit", function(e){
  e.preventDefault();
  const control = document.getElementById("control").value.trim();
  const nombre = document.getElementById("nombre").value.trim();
  const tarjeta = document.getElementById("numTarjeta").value.trim();
  const expira = document.getElementById("expira").value.trim();
  const cvv = document.getElementById("cvv").value.trim();
  const msg = document.getElementById("mensajeError");

  if (!/^[0-9]{14}$/.test(control)) {
    msg.style.display = "block";
    msg.textContent = "⚠️ El número de control debe tener exactamente 14 dígitos numéricos.";
    return;
  }

  if (!nombre || !tarjeta || !expira || !cvv) {
    msg.style.display = "block";
    msg.textContent = "⚠️ Todos los campos son obligatorios.";
    return;
  }

  if (!/^[0-9]{16}$/.test(tarjeta)) {
    msg.style.display = "block";
    msg.textContent = "⚠️ El número de tarjeta debe tener 16 dígitos.";
    return;
  }

  if (!/^(0[1-9]|1[0-2])\/\d{2}$/.test(expira)) {
    msg.style.display = "block";
    msg.textContent = "⚠️ La fecha de expiración debe tener formato MM/AA.";
    return;
  }

  if (!/^[0-9]{3}$/.test(cvv)) {
    msg.style.display = "block";
    msg.textContent = "⚠️ El CVV debe tener 3 dígitos.";
    return;
  }

  msg.style.display = "none";
  document.getElementById("formulario").style.display = "none";
  document.getElementById("confirmacion").style.display = "block";
});
</script>

</body>
</html>
