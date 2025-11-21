<?php
require_once __DIR__ . '/../modelo/Producto.php';

$m = new Producto();
$rows = $m->listar();

function img_url_resolver(?string $ruta, $id): string {
  $ruta = trim((string)$ruta);
  if ($ruta === '') {
    return 'https://picsum.photos/seed/' . urlencode($id) . '/400/240';
  }
  if (stripos($ruta, 'http') === 0 || strpos($ruta, '/') === 0) {
    return $ruta;
  }
  return '../' . ltrim($ruta, '/');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cafetería - Catálogo</title>
<link rel="stylesheet" href="../assets/estilos.css">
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
  .overlay { background: rgba(0,0,0,0.55); position: fixed; inset: 0; z-index: -1; }

  .topbar {
    background: rgba(30,20,15,0.8);
    border-bottom: 1px solid rgba(255,255,255,0.08);
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
  }
  .topbar h1 { font-family: "Georgia", serif; letter-spacing: 1px; color: #f4e3c1; }
  .topbar nav a {
    color: #f4e3c1; text-decoration: none; margin-left: 14px; padding: 6px 10px;
    border-radius: 8px; transition: background .2s;
  }
  .topbar nav a:hover { background: rgba(255,255,255,0.1); }
  #cartCount {
    display:inline-block; min-width:18px; padding:2px 6px; margin-left:6px;
    background:#d4a574; color:#3b2a20; border-radius:999px; font-weight:700; font-size:.85rem; text-align:center;
  }

  h2 { color: #f4e3c1; text-align: center; margin-bottom: 24px; }
  .wrap { max-width: 1000px; margin: 0 auto; padding: 32px 16px; }

  .grid { display: grid; grid-template-columns: repeat(auto-fill,minmax(240px,1fr)); gap: 18px; }
  .prod-card {
    background: rgba(37,26,21,0.85);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px; overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    transition: transform .15s ease, box-shadow .2s ease;
  }
  .prod-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.5); }
  .prod-card img { width: 100%; height: 180px; object-fit: cover; }
  .prod-card h3 { margin: 10px 12px 4px; font-family: "Georgia", serif; color: #f4e3c1; }
  .prod-card p { margin: 0 12px 6px; color: #c6b8a6; }
  .prod-card strong { margin-left: 12px; font-size: 1.1rem; color: #e8d7b4; }

  .btn-agregar {
    background: #d4a574; border: none; padding: 8px 12px; border-radius: 10px;
    margin: 10px 12px 14px; font-weight: bold; cursor: pointer; color: #3b2a20; transition: background .2s;
  }
  .btn-agregar:hover { background: #e2b985; }
  .btn-sm {
    background: transparent; border: 1px solid #d4a574; color: #f4e3c1;
    padding: 6px 10px; border-radius: 8px; text-decoration: none; font-size: .9rem; transition: background .2s;
  }
  .btn-sm:hover { background: rgba(212,165,116,0.2); }

  /* Mensaje flotante */
  #alertaAgregado {
    position: fixed; top: 20px; right: 20px;
    background: rgba(56,189,248,0.95); color: #0b1220;
    font-weight: bold; padding: 12px 20px; border-radius: 12px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.3); display: none;
    animation: fadeInOut 3s ease forwards; z-index: 100;
  }
  @keyframes fadeInOut {
    0% { opacity: 0; transform: translateY(-10px); }
    10%, 90% { opacity: 1; transform: translateY(0); }
    100% { opacity: 0; transform: translateY(-10px); }
  }
</style>
</head>
<body>
<div class="overlay"></div>

<header class="topbar">
  <h1>☕ Cafetería</h1>
  <nav>
    <a href="catalogo_publico.php">Inicio</a>
    <a href="catalogo_productos.php">Catalogo de productos</a>
    <a href="carrito.php">Ver carrito <span id="cartCount">0</span></a>
    <a href="login.php">Iniciar sesión</a>
  </nav>
</header>

<main class="wrap">
  <h2>Menú de productos</h2>
  <section class="grid">
    <?php
    $hay = false;
    foreach ($rows as $p):
      if ((int)$p['activo'] !== 1) continue;
      $hay = true;
      $img = img_url_resolver($p['imagen_url'] ?? '', $p['id']);
    ?>
      <article class="prod-card">
        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
        <h3><?= htmlspecialchars($p['nombre']) ?></h3>
        <p><?= htmlspecialchars($p['categoria'] ?? '') ?></p>
        <strong>$<?= number_format((float)$p['precio'],2) ?></strong>

        <!-- Botón de agregar por AJAX -->
        <button class="btn-agregar" data-id="<?= (int)$p['id'] ?>">Agregar</button>
        <a class="btn-sm" href="carrito.php">Ver carrito</a>
      </article>
    <?php endforeach; ?>
    <?php if (!$hay): ?>
      <p class="muted">No hay productos activos por ahora.</p>
    <?php endif; ?>
  </section>
</main>

<!-- Mensaje flotante -->
<div id="alertaAgregado">Producto agregado al carrito 🛒</div>

<script>
// Inicializa contador real al cargar
(async function initCount(){
  try{
    const r = await fetch('../controlador/CarritoController.php?accion=count', {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept':'application/json' }
    });
    const d = await r.json();
    if (d?.ok && typeof d.count !== 'undefined') {
      document.getElementById('cartCount').textContent = d.count;
    }
  }catch(e){ /* silencioso */ }
})();

// Manejo de "Agregar" por AJAX
document.querySelectorAll('.btn-agregar').forEach(btn=>{
  btn.addEventListener('click', async ()=>{
    const id = btn.dataset.id;
    const fd = new FormData();
    fd.append('accion','add');
    fd.append('id', id);
    fd.append('ajax','1'); // para que el controlador responda JSON (sin redirect)

    try {
      const res = await fetch('../controlador/CarritoController.php', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept':'application/json' },
        body: fd
      });
      const data = await res.json();

      // Mensaje flotante
      const alerta = document.getElementById('alertaAgregado');
      alerta.textContent = (data?.msg ? data.msg : 'Producto agregado al carrito') + ' 🛒';
      alerta.style.display = 'block';
      setTimeout(()=> alerta.style.display='none', 2800);

      // Actualiza contador
      if (typeof data?.count !== 'undefined') {
        document.getElementById('cartCount').textContent = data.count;
      }
    } catch(err) {
      alert('Error al agregar el producto.');
      console.error(err);
    }
  });
});
</script>
</body>
</html>
