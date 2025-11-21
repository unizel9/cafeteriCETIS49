<?php
require_once __DIR__ . '/../modelo/Usuario.php';
require_once __DIR__ . '/../modelo/Pedido.php';

session_start();
Usuario::exigirRol(['admin']);

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';
$id     = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);

function back($msg='', $ok=true){
  $q = $ok ? 'ok=' : 'error=';
  header('Location: ../vistas/pedidos_admin.php?'.$q.urlencode($msg));
  exit;
}

try {
  $m = new Pedido();

  if ($accion === 'estado' && $id>0) {
    $estado = trim($_POST['estado'] ?? '');
    $m->setEstado($id, $estado);
    back('Estado actualizado');
  }

  if ($accion === 'eliminar' && $id>0) {
    $m->eliminar($id);
    back('Pedido eliminado');
  }

  back('Acción no válida', false);

} catch (Throwable $e) {
  back('Error: '.$e->getMessage(), false);
}
