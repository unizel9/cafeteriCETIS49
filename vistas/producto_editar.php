<?php
require_once __DIR__ . '/../modelo/Usuario.php';
require_once __DIR__ . '/../modelo/Producto.php';
Usuario::exigirRol(['admin']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
  header('Location: panel_admin.php?error=' . urlencode('ID inválido'));
  exit;
}

$m = new Producto();
$p = $m->buscar($id);
if (!$p) {
  header('Location: panel_admin.php?error=' . urlencode('Producto no encontrado'));
  exit;
}

function img_url_resolver(?string $ruta, $id): string {
  $ruta = trim((string)$ruta);
  if ($ruta === '') return 'https://picsum.photos/seed/' . urlencode($id) . '/600/360';
  if (stripos($ruta, 'http') === 0 || strpos($ruta, '/') === 0) return $ruta;
  return '../' . ltrim($ruta, '/');
}

$ok    = $_GET['ok'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Editar producto #<?= (int)$p['id'] ?> | Admin</title>
<link rel="stylesheet" href="../assets/estilos.css" />
<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background: #1b130f url("../assets/fondo_cafe.jpg") center/cover fixed no-repeat;
  color: #f8f7f4;
  margin: 0; padding: 0;
}

.topbar {
  background: rgba(30,20,15,0.9);
  padding: 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-bottom: 1px solid rgba(255,255,255,.1);
  box-shadow: 0 4px 12px rgba(0,0,0,.5);
}

.topbar h1 { font-family: Georgia, serif; color:#f4e3c1; margin:0; }
.topbar nav a {
  color:#f4e3c1; text-decoration:none; margin-left:12px;
  padding:6px 10px; border-radius:6px; transition: background .2s;
}
.topbar nav a:hover { background: rgba(255,255,255,.1); }

.wrap {
  max-width: 900px;
  margin: 24px auto;
  padding: 0 12px;
}

.card {
  background: rgba(37,26,21,.9);
  border: 1px solid rgba(255,255,255,.1);
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 8px 20px rgba(0,0,0,.4);
}

.grid2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

label {
  display:block;
  margin-top:12px;
  font-weight:600;
  color:#f4e3c1;
}

input[type="text"],
input[type="number"],
textarea,
select,
input[type="file"] {
  width: 100%;
  padding: 8px 10px;
  border-radius: 8px;
  border:1px solid rgba(255,255,255,.2);
  background: rgba(255,255,255,.1);
  color:#fff;
  margin-top:4px;
}

textarea { resize: vertical; }

button {
  margin-top: 16px;
  padding: 10px 20px;
  background:#d4a574;
  color:#1b130f;
  border:none;
  border-radius:8px;
  font-weight:600;
  cursor:pointer;
  transition: all .2s;
}
button:hover { background:#b6894a; }

.btn-outline {
  display:inline-block;
  margin-top:16px;
  padding:10px 20px;
  border:1px solid #d4a574;
  border-radius:8px;
  color:#f4e3c1;
  text-decoration:none;
  font-weight:600;
  transition: all .2s;
}
.btn-outline:hover { background: rgba(212,165,116,.2); }

.preview {
  width:100%;
  max-width:400px;
  height:240px;
  object-fit:cover;
  border-radius:12px;
  border:1px solid rgba(255,255,255,.2);
}

.alert {
  padding:10px 16px;
  border-radius:8px;
  margin-bottom:16px;
  font-weight:600;
}
.alert.ok { background: rgba(16,185,129,.2); color:#d1fae5; }
.alert.error { background: rgba(239,68,68,.2); color:#fecaca; }

@media (max-width: 720px) {
  .grid2 { grid-template-columns: 1fr; }
  .preview { max-width:100%; height:auto; }
}
</style>
</head>
<body>

<header class="topbar">
  <h1>Editar producto</h1>
  <nav>
    <a href="panel_admin.php">Volver a Admin</a>
    <a href="catalogo_productos.php">Catálogo</a>
    <a class="logout" href="../controlador/Logout.php">Salir</a>
  </nav>
</header>

<main class="wrap">
  <?php if ($ok): ?><div class="alert ok"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <form class="card" action="../controlador/ProductoController.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="accion" value="actualizar">
    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
    <input type="hidden" name="imagen_url" value="<?= htmlspecialchars($p['imagen_url'] ?? '') ?>">

    <div class="grid2">
      <div>
        <label>Nombre</label>
        <input type="text" name="nombre" required value="<?= htmlspecialchars($p['nombre']) ?>">

        <label>Categoría</label>
        <input type="text" name="categoria" value="<?= htmlspecialchars($p['categoria'] ?? '') ?>">

        <label>Precio</label>
        <input type="number" step="0.01" min="0" name="precio" required value="<?= htmlspecialchars($p['precio']) ?>">

        <label>Descripción</label>
        <textarea name="descripcion" rows="4"><?= htmlspecialchars($p['descripcion'] ?? '') ?></textarea>

        <label>Activo</label>
        <select name="activo">
          <option value="1" <?= (int)$p['activo']===1?'selected':''; ?>>Sí</option>
          <option value="0" <?= (int)$p['activo']===0?'selected':''; ?>>No</option>
        </select>
      </div>

      <div>
        <label>Imagen actual</label>
        <img id="imgPrev" class="preview" src="<?= htmlspecialchars(img_url_resolver($p['imagen_url'] ?? '', $p['id'])) ?>" alt="Vista previa">

        <label class="mt-2">Reemplazar imagen (opcional)</label>
        <input type="file" name="imagen_file" accept="image/*" onchange="previewFile(event)">
        <p class="muted mt-1">Formatos: JPG/PNG/WEBP/GIF. Máx 2MB.</p>
      </div>
    </div>

    <button type="submit">Guardar cambios</button>
    <a href="panel_admin.php" class="btn-outline">Cancelar</a>
  </form>
</main>

<script>
function previewFile(e){
  const [file] = e.target.files || [];
  if(!file) return;
  const url = URL.createObjectURL(file);
  document.getElementById('imgPrev').src = url;
}
</script>

</body>
</html>
