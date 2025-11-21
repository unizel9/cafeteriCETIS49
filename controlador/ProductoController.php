<?php
// controlador/ProductoController.php
require_once __DIR__ . '/../config/session_bootstrap.php';
require_once __DIR__ . '/../modelo/Producto.php';

exigir_roles(['admin']);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$accion = $method === 'POST'
    ? ($_POST['accion'] ?? '')
    : ($_GET['accion'] ?? '');

function volver(string $msg = '', bool $ok = true): void {
    $q = $ok ? 'ok=' : 'error=';
    header('Location: ../vistas/panel_admin.php?' . $q . urlencode($msg));
    exit;
}

/**
 * Maneja la subida de una imagen desde un campo file.
 *
 * - $campo: nombre del input file (ej: "imagen_file")
 * - $fallback: valor que se usará si NO se sube archivo o hay error
 *
 * Devuelve SIEMPRE una cadena:
 *   - Ruta relativa tipo "assets/uploads/xxxx.jpg" si se subió bien
 *   - O el $fallback si no hay archivo o algo salió mal
 */
function manejar_subida_imagen(string $campo, string $fallback = ''): string
{
    if (!isset($_FILES[$campo])) {
        return trim($fallback);
    }

    $file = $_FILES[$campo];

    // Si no se seleccionó archivo
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return trim($fallback);
    }

    // Si hubo algún error en la subida
    if ($file['error'] !== UPLOAD_ERR_OK) {
        // Podríamos loguear el error, pero no rompemos nada
        return trim($fallback);
    }

    $tmp  = $file['tmp_name'] ?? '';
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return trim($fallback);
    }

    // Validar que sea imagen
    $info = @getimagesize($tmp);
    if ($info === false) {
        return trim($fallback);
    }

    // Determinar extensión
    $tipo = $info[2]; // IMAGETYPE_*
    $ext  = image_type_to_extension($tipo, false); // "jpeg", "png", etc
    $ext  = strtolower($ext);

    // Extensiones permitidas
    $permitidas = ['jpg','jpeg','png','gif','webp'];
    if (!in_array($ext, $permitidas, true)) {
        // Por seguridad, forzamos jpg
        $ext = 'jpg';
    }

    // Generar nombre aleatorio
    try {
        $nombre = bin2hex(random_bytes(10)) . '.' . $ext;
    } catch (Throwable $e) {
        $nombre = uniqid('img_', true) . '.' . $ext;
    }

    // Ruta relativa (como la espera tu helper img_url_resolver)
    $rutaRel = 'assets/uploads/' . $nombre;

    // Ruta absoluta en el servidor
    $destino = __DIR__ . '/../' . $rutaRel;

    // Crear carpeta si no existe
    $dir = dirname($destino);
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }

    // Mover archivo
    if (!@move_uploaded_file($tmp, $destino)) {
        return trim($fallback);
    }

    return $rutaRel;
}

$model = new Producto();

// === Crear producto ===
if ($method === 'POST' && $accion === 'crear') {

    // Primero tomamos lo que venga por URL
    $imagenUrlPost = trim($_POST['imagen_url'] ?? '');

    // Si se sube un archivo, este tiene prioridad sobre la URL
    $imagenFinal = manejar_subida_imagen('imagen_file', $imagenUrlPost);

    $data = [
        'nombre'      => trim($_POST['nombre'] ?? ''),
        'descripcion' => trim($_POST['descripcion'] ?? ''),
        'categoria'   => trim($_POST['categoria'] ?? ''), // como texto
        'precio'      => (float)($_POST['precio'] ?? 0),
        'imagen_url'  => $imagenFinal,
        'activo'      => isset($_POST['activo']) ? 1 : 0,
    ];

    if ($data['nombre'] === '') {
        volver('El nombre es obligatorio', false);
    }

    $ok = $model->crear($data);
    volver($ok ? 'Producto creado' : 'No se pudo crear el producto', $ok);
}

// === Actualizar producto ===
if ($method === 'POST' && $accion === 'actualizar') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) volver('ID inválido', false);

    // Valor actual de la imagen (hidden en producto_editar.php)
    $imagenActual = trim($_POST['imagen_url'] ?? '');

    // Si se sube un nuevo archivo, reemplaza la imagen, sino se mantiene la actual
    $imagenFinal = manejar_subida_imagen('imagen_file', $imagenActual);

    $data = [
        'nombre'      => trim($_POST['nombre'] ?? ''),
        'descripcion' => trim($_POST['descripcion'] ?? ''),
        'categoria'   => trim($_POST['categoria'] ?? ''),
        'precio'      => (float)($_POST['precio'] ?? 0),
        'imagen_url'  => $imagenFinal,
        'activo'      => isset($_POST['activo']) ? 1 : 0,
    ];

    if ($data['nombre'] === '') {
        volver('El nombre es obligatorio', false);
    }

    $ok = $model->actualizar($id, $data);
    volver($ok ? 'Producto actualizado' : 'No se pudo actualizar el producto', $ok);
}

// === Eliminar producto ===
if ($method === 'POST' && $accion === 'eliminar') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) volver('ID inválido', false);

    $ok = $model->eliminar($id);
    volver($ok ? 'Producto eliminado' : 'No se pudo eliminar el producto', $ok);
}

// === Activar / Desactivar producto ===
if ($method === 'POST' && in_array($accion, ['activar','desactivar'], true)) {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) volver('ID inválido', false);

    $activo = $accion === 'activar' ? 1 : 0;
    $ok = $model->setActivo($id, $activo);
    volver($ok ? ($activo ? 'Producto activado' : 'Producto desactivado') : 'No se pudo actualizar estado', $ok);
}

volver('Acción no reconocida', false);
