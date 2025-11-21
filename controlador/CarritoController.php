<?php
require_once __DIR__ . '/../modelo/Producto.php';
session_start();

/*
Estructura del carrito en $_SESSION['cart'] =
[
  product_id => [
    'id' => int,
    'nombre' => string,
    'precio' => float,
    'cantidad' => int,
    'imagen_url' => string
  ],
  ...
]
*/

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';
$id     = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);

function redirect(string $url){ header('Location: ' . $url); exit; }
function cart_init(){ if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) $_SESSION['cart'] = []; }
function cart_total(): float {
  $t = 0;
  foreach(($_SESSION['cart'] ?? []) as $item){ $t += (float)$item['precio'] * (int)$item['cantidad']; }
  return $t;
}
function cart_count(): int {
  $c = 0;
  foreach(($_SESSION['cart'] ?? []) as $item){ $c += (int)$item['cantidad']; }
  return $c;
}

/* --- Respuestas JSON para AJAX --- */
function wants_json(): bool {
  if (isset($_POST['ajax']) && $_POST['ajax'] === '1') return true;
  $xr = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
  if ($xr === 'xmlhttprequest') return true;
  $acc = $_SERVER['HTTP_ACCEPT'] ?? '';
  return stripos($acc, 'application/json') !== false;
}
function respond_json(array $data): void {
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($data);
  exit;
}

cart_init();
$m = new Producto();

/* =======================
   API: contar items
======================= */
if ($accion === 'count') {
  if (wants_json()) respond_json(['ok' => true, 'count' => cart_count()]);
  redirect('../vistas/carrito.php');
}

/* =======================
   Agregar al carrito
======================= */
if ($accion === 'add' && $id > 0) {
  $p = $m->buscar($id);
  if ($p && (int)$p['activo'] === 1) {
    if (!isset($_SESSION['cart'][$id])) {
      $img = trim($p['imagen_url'] ?? '');
      $_SESSION['cart'][$id] = [
        'id'        => (int)$p['id'],
        'nombre'    => (string)$p['nombre'],
        'precio'    => (float)$p['precio'], // Precio desde servidor
        'cantidad'  => 1,
        'imagen_url'=> $img,
      ];
    } else {
      $_SESSION['cart'][$id]['cantidad']++;
    }
  }

  if (wants_json()) {
    respond_json([
      'ok'    => true,
      'msg'   => 'Producto agregado',
      'count' => cart_count(),
    ]);
  }
  redirect('../vistas/carrito.php');
}

/* =======================
   Cambiar cantidad
======================= */
if ($accion === 'update' && $id > 0) {
  $qty = max(1, (int)($_POST['cantidad'] ?? 1));
  if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['cantidad'] = $qty;
  }
  if (wants_json()) {
    respond_json(['ok' => true, 'count' => cart_count(), 'total' => cart_total()]);
  }
  redirect('../vistas/carrito.php');
}

/* =======================
   Quitar ítem
======================= */
if ($accion === 'remove' && $id > 0) {
  unset($_SESSION['cart'][$id]);
  if (wants_json()) {
    respond_json(['ok' => true, 'count' => cart_count(), 'total' => cart_total()]);
  }
  redirect('../vistas/carrito.php');
}

/* =======================
   Vaciar carrito
======================= */
if ($accion === 'clear') {
  $_SESSION['cart'] = [];
  if (wants_json()) {
    respond_json(['ok' => true, 'count' => 0, 'total' => 0]);
  }
  redirect('../vistas/carrito.php');
}

/* =======================
   Finalizar compra
======================= */
if ($accion === 'checkout') {
  if (empty($_SESSION['cart'])) {
    redirect('../vistas/carrito.php?error=' . urlencode('Tu carrito está vacío'));
  }

  $nombre   = trim($_POST['nombre'] ?? '');
  $email    = trim($_POST['email'] ?? '');
  $telefono = trim($_POST['telefono'] ?? '');
  if ($nombre === '') {
    redirect('../vistas/carrito.php?error=' . urlencode('Ingresa tu nombre'));
  }

  require_once __DIR__ . '/../config/Conexion.php';
  $db = Conexion::conectar();
  $db->begin_transaction();

  try {
    $total = cart_total();

    // Insert pedido
    $st = $db->prepare("INSERT INTO pedidos (nombre_cliente, email, telefono, total) VALUES (?,?,?,?)");
    if (!$st) throw new RuntimeException($db->error);
    $st->bind_param('sssd', $nombre, $email, $telefono, $total);
    $st->execute();
    $pedido_id = $st->insert_id;
    $st->close();

    // Insert detalles (TIPOS CORRECTOS: i i s d i d  => 'iisdid')
    $st2 = $db->prepare("INSERT INTO detalle_pedido (pedido_id, producto_id, nombre, precio, cantidad, subtotal) 
                         VALUES (?,?,?,?,?,?)");
    if (!$st2) throw new RuntimeException($db->error);

    foreach ($_SESSION['cart'] as $item) {
      $pid = (int)$item['id'];
      // Revalidar producto
      $p = $m->buscar($pid);
      if (!$p || (int)$p['activo'] !== 1) continue;

      $precio = (float)$p['precio'];
      $cant   = (int)$item['cantidad'];
      $sub    = $precio * $cant;

      $st2->bind_param('iisdid', $pedido_id, $pid, $p['nombre'], $precio, $cant, $sub);
      $st2->execute();
    }
    $st2->close();

    $db->commit();
    $_SESSION['cart'] = [];

    // Para AJAX podrías responder JSON aquí si lo necesitas:
    if (wants_json()) {
      respond_json(['ok' => true, 'pedido_id' => $pedido_id, 'msg' => 'Pedido realizado']);
    }

    redirect('../vistas/confirmacion.php?id=' . $pedido_id . '&ok=' . urlencode('¡Pedido realizado!'));

  } catch (Throwable $e) {
    $db->rollback();
    if (wants_json()) {
      respond_json(['ok' => false, 'error' => 'Error al procesar: ' . $e->getMessage()]);
    }
    redirect('../vistas/carrito.php?error=' . urlencode('Error al procesar: ' . $e->getMessage()));
  }
}

/* =======================
   Fallback
======================= */
redirect('../vistas/catalogo_publico.php');
