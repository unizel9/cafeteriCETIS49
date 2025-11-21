<?php
require_once __DIR__ . '/../modelo/Usuario.php';
Usuario::exigirRol(['admin']);
$ok    = $_GET['ok'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Nuevo producto | Admin</title>
  <link rel="stylesheet" href="../assets/estilos.css" />
  <style>
    /* ====== Fondo minimalista tipo cafetería ====== */
    body {
      margin: 0;
      font-family: "Inter", "Segoe UI", sans-serif;
      color: #f8f7f4;
      background-color: #1b130f;
      background-image:
        radial-gradient(1200px 600px at 10% -10%, rgba(56,32,18,0.45), transparent 60%),
        radial-gradient(1000px 700px at 100% 30%, rgba(180,130,80,0.20), transparent 70%),
        radial-gradient(600px 400px at 40% 90%, rgba(212,165,116,0.15), transparent 70%),
        linear-gradient(180deg, rgba(0,0,0,0.25), rgba(27,19,15,0.95));
      background-attachment: fixed;
      background-size: cover;
      position: relative;
      overflow-x: hidden;
    }

    /* textura/grano sutil */
    body::before {
      content: "";
      position: fixed;
      inset: 0;
      pointer-events: none;
      background-image:
        radial-gradient(circle at 15% 20%, rgba(255,255,255,.03) 1px, transparent 1px),
        radial-gradient(circle at 80% 40%, rgba(0,0,0,.04) 1px, transparent 1px);
      background-size: 120px 120px, 140px 140px;
      mix-blend-mode: overlay;
      opacity: 0.5;
      z-index: -1;
    }

    /* vapor sutil arriba */
    body::after {
      content: "";
      position: fixed;
      left: 0; right: 0; top: 0; height: 25vh;
      pointer-events: none;
      background: radial-gradient(50% 30% at 50% 0%, rgba(255,255,255,.08), transparent 70%);
      filter: blur(6px);
      opacity: .8;
      z-index: -1;
    }

    /* ====== Estructura ====== */
    .topbar {
      background: rgba(30,20,15,0.85);
      box-shadow: 0 4px 12px rgba(0,0,0,0.4);
      border-bottom: 1px solid rgba(255,255,255,0.08);
      position: sticky;
      top: 0;
      backdrop-filter: blur(8px);
    }

    .topbar h1 {
      font-family: "Georgia", serif;
      color: #f4e3c1;
    }

    main {
      max-width: 900px;
      margin: 0 auto;
      padding: 2rem 1rem;
      animation: fadeIn 0.8s ease;
    }

    h2 {
      text-align: center;
      font-family: "Georgia", serif;
      color: #f4e3c1;
      margin-bottom: 1.5rem;
    }

    form.card {
      background: rgba(37,26,21,0.85);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 18px;
      padding: 24px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.5);
      backdrop-filter: blur(8px);
    }

    label {
      font-weight: 600;
      color: #f4e3c1;
      margin-top: 10px;
      display: block;
    }

    input, textarea, select {
      width: 100%;
      margin-top: 4px;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.2);
      background: rgba(255,255,255,0.08);
      color: #fff;
      font-size: 1rem;
      transition: border 0.2s ease, background 0.2s ease;
    }

    input:focus, textarea:focus, select:focus {
      border-color: #d4a574;
      background: rgba(255,255,255,0.12);
      outline: none;
    }

    button {
      background: #d4a574;
      color: #3b2a20;
      border: none;
      border-radius: 10px;
      padding: 10px 18px;
      margin-top: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.2s, background 0.2s;
    }

    button:hover {
      background: #e2b985;
      transform: translateY(-1px);
    }

    .btn-outline {
      border: 1px solid #d4a574;
      color: #f4e3c1;
      background: transparent;
      padding: 10px 18px;
      border-radius: 10px;
      text-decoration: none;
      margin-left: 8px;
      transition: background 0.2s;
    }

    .btn-outline:hover {
      background: rgba(212,165,116,0.2);
    }

    .preview {
      width: 100%;
      max-width: 340px;
      height: 220px;
      border-radius: 12px;
      border: 1px solid rgba(255,255,255,0.15);
      object-fit: cover;
      margin-top: 10px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .preview:hover {
      transform: scale(1.03);
      box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .fade-success {
      animation: pulseSuccess 0.6s ease;
    }

    @keyframes pulseSuccess {
      0% { box-shadow: 0 0 0 0 rgba(34,197,94,0.5); }
      70% { box-shadow: 0 0 0 10px rgba(34,197,94,0); }
      100% { box-shadow: 0 0 0 0 rgba(34,197,94,0); }
    }
  </style>
</head>
<body>
<header class="topbar">
  <h1>Administración</h1>
  <nav>
    <a href="panel_admin.php">Volver a Admin</a>
    <a href="catalogo_productos.php">Catálogo</a>
    <a class="logout" href="../controlador/Logout.php">Salir</a>
  </nav>
</header>

<main>
  <h2>Crear nuevo producto</h2>

  <?php if ($ok): ?><div class="alert ok"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <form class="card" id="formProducto" action="../controlador/ProductoController.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="accion" value="crear">

    <div class="grid2">
      <div>
        <label>Nombre</label>
        <input type="text" name="nombre" required placeholder="Ej. Latte">

        <label>Categoría</label>
        <input type="text" name="categoria" placeholder="Bebidas / Repostería / Otros">

        <label>Precio</label>
        <input type="number" step="0.01" min="0" name="precio" required placeholder="0.00">

        <label>Descripción</label>
        <textarea name="descripcion" rows="4" placeholder="Ingredientes o detalles..."></textarea>

        <label>Activo</label>
        <select name="activo">
          <option value="1" selected>Sí</option>
          <option value="0">No</option>
        </select>
      </div>

      <div>
        <label>Imagen (archivo)</label>
        <input type="file" name="imagen_file" accept="image/*" onchange="previewFile(event)">
        <img id="imgPrev" class="preview" src="https://picsum.photos/seed/preview/600/400" alt="Vista previa">

        <label class="mt-2">O URL (opcional)</label>
        <input type="url" name="imagen_url" placeholder="https://... (se ignora si subes archivo)">
      </div>
    </div>

    <button type="submit" id="btnGuardar">Guardar producto</button>
    <a href="panel_admin.php" class="btn-outline">Cancelar</a>
  </form>
</main>

<script>
const form = document.getElementById("formProducto");
const btn = document.getElementById("btnGuardar");
const imgPrev = document.getElementById("imgPrev");

form.addEventListener("submit", (e) => {
  btn.disabled = true;
  btn.textContent = "Guardando...";
  btn.style.opacity = "0.6";
});

function previewFile(e) {
  const [file] = e.target.files || [];
  if (!file) return;
  const url = URL.createObjectURL(file);
  imgPrev.src = url;
  imgPrev.classList.add("fade-success");
  setTimeout(() => imgPrev.classList.remove("fade-success"), 700);
}
</script>
</body>
</html>
