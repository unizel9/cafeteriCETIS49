<?php
session_start();
$ok = $_GET['ok'] ?? '';
$error = $_GET['error'] ?? '';

function img_resolver($ruta, $id){
  $ruta = trim((string)$ruta);
  if ($ruta === '') return 'https://picsum.photos/seed/' . urlencode($id) . '/200/120';
  if (stripos($ruta, 'http') === 0 || strpos($ruta, '/') === 0) return $ruta;
  return '../' . ltrim($ruta, '/');
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $i) $total += (float)$i['precio'] * (int)$i['cantidad'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Tu carrito | Cafetería</title>
<link rel="stylesheet" href="../assets/estilos.css" />
<style>
  /* === Fondo temático tipo cafetería === */
  body {
    margin: 0;
    font-family: 'Segoe UI', Roboto, Inter, sans-serif;
    color: #f8f7f4;
    background: #1b130f url("../assets/fondo_cafe.jpg") no-repeat center center fixed;
    background-size: cover;
    backdrop-filter: blur(3px);
  }
  .overlay {
    background: rgba(0,0,0,0.55);
    position: fixed;
    inset: 0;
    z-index: -1;
  }

  .topbar {
    background: rgba(30,20,15,0.8);
    border-bottom: 1px solid rgba(255,255,255,0.08);
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
  }

  .topbar h1 {
    font-family: "Georgia", serif;
    letter-spacing: 1px;
    color: #f4e3c1;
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

  h2, h3 {
    color: #f4e3c1;
  }

  .wrap {
    max-width: 900px;
    margin: 0 auto;
    padding: 32px 16px;
  }

  .card {
    background: rgba(37,26,21,0.85);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.4);
  }

  .row {
    display:grid;
    grid-template-columns: 120px 1fr auto;
    gap:12px;
    align-items:center;
    border-bottom:1px solid rgba(255,255,255,0.08);
    padding:10px 0;
  }

  .row img {
    width:120px;
    height:80px;
    object-fit:cover;
    border-radius:8px;
    border:1px solid rgba(255,255,255,0.15);
  }

  .qty {
    width:70px;
    padding:6px;
    background: rgba(255,255,255,0.1);
    color:#fff;
    border:1px solid rgba(255,255,255,0.25);
    border-radius:8px;
    text-align:center;
  }

  button {
    background: #d4a574;
    border: none;
    padding: 8px 12px;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    color: #3b2a20;
    transition: background .2s;
  }
  button:hover { background: #e2b985; }

  .btn-sm {
    background: transparent;
    border: 1px solid #d4a574;
    color: #f4e3c1;
    padding: 6px 10px;
    border-radius: 8px;
    text-decoration: none;
    font-size: .9rem;
    transition: background .2s;
  }
  .btn-sm:hover { background: rgba(212,165,116,0.2); }

  label {
    color: #c6b8a6;
    font-size: .95rem;
  }

  input[type="text"], input[type="email"] {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.25);
    color: #fff;
    border-radius: 10px;
    padding: 8px;
    width: 100%;
  }

  .muted { color: #c6b8a6; }
  .right { text-align:right; }
</style>
</head>
<body>
<div class="overlay"></div>

<header class="topbar">
  <h1>🛍️ Tu carrito</h1>
  <nav>
    <a href="catalogo_publico.php">Seguir comprando</a>
    <a href="login.php">Iniciar sesión</a>
  </nav>
</header>

<main class="wrap">
  <?php if ($ok): ?><div class="alert ok"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <div class="card">
    <?php if (!$cart): ?>
      <p class="muted">Tu carrito está vacío.</p>
    <?php else: ?>
      <?php foreach ($cart as $item): ?>
        <div class="row">
          <img src="<?= htmlspecialchars(img_resolver($item['imagen_url'] ?? '', $item['id'])) ?>" alt="">
          <div>
            <strong><?= htmlspecialchars($item['nombre']) ?></strong><br>
            <span class="muted">$<?= number_format((float)$item['precio'],2) ?></span>
          </div>
          <div style="text-align:right;">
            <form action="../controlador/CarritoController.php" method="POST" style="display:inline-block;">
              <input type="hidden" name="accion" value="update">
              <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
              <input class="qty" type="number" min="1" name="cantidad" value="<?= (int)$item['cantidad'] ?>" />
              <button class="btn-sm" type="submit">↻</button>
            </form>
            <form action="../controlador/CarritoController.php" method="POST" style="display:inline-block;margin-left:6px;">
              <input type="hidden" name="accion" value="remove">
              <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
              <button class="btn-sm danger" type="submit">✖</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>

      <div class="right mt-2"><strong>Total: $<?= number_format($total,2) ?></strong></div>

      <div class="mt-2">
        <h3>Finalizar compra</h3>
        <form action="../controlador/CarritoController.php" method="POST" class="grid2">
          <input type="hidden" name="accion" value="checkout">
          <div>
            <label>Nombre</label>
            <input type="text" name="nombre" required placeholder="Tu nombre">
          </div>
          <div>
            <label>Email (opcional)</label>
            <input type="email" name="email" placeholder="tucorreo@ejemplo.com">
          </div>
          <div>
            <label>Teléfono (opcional)</label>
            <input type="text" name="telefono" placeholder="555-123-4567">
          </div>
          <div style="align-self:end;">
            <button type="submit">Finalizar compra</button>
            <a class="btn-sm" href="../controlador/CarritoController.php?accion=clear" style="margin-left:8px;">Vaciar</a>
          </div>
        </form>
      </div>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
