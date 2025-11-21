<?php
require_once __DIR__ . '/../modelo/Conexion.php';
$db = (new Conexion())->getPdo();
$accion = $_REQUEST['accion'] ?? '';
header('Content-Type: application/json; charset=utf-8');

if($accion === 'buscar'){
  $nc = $_GET['numero_control'] ?? '';
  $st = $db->prepare("SELECT * FROM usuarios WHERE numero_control = ?");
  $st->execute([$nc]);
  $u = $st->fetch(PDO::FETCH_ASSOC);

  // pedidos listos
  $st2 = $db->prepare("SELECT * FROM pedidos WHERE numero_control = ? AND estado IN ('listo') ORDER BY fecha_pedido DESC");
  $st2->execute([$nc]);
  $ped = $st2->fetchAll(PDO::FETCH_ASSOC);
  if($u) echo json_encode(['ok'=>true,'usuario'=>$u,'pedidos_listos'=>$ped]);
  else echo json_encode(['ok'=>false,'msg'=>'no encontrado']);
  exit;
}

if($accion === 'historial'){
  $nc = $_GET['numero_control'] ?? '';
  $st = $db->prepare("SELECT * FROM pedidos WHERE numero_control = ? ORDER BY fecha_pedido DESC");
  $st->execute([$nc]);
  echo json_encode(['ok'=>true,'pedidos' => $st->fetchAll(PDO::FETCH_ASSOC)]);
  exit;
}

if($accion === 'bloquear' || $accion === 'desbloquear'){
  $nc = $_POST['numero_control'] ?? '';
  $b = ($accion === 'bloquear') ? 1 : 0;
  $st = $db->prepare("UPDATE usuarios SET bloqueado=? WHERE numero_control=?");
  $ok = $st->execute([$b,$nc]);
  echo json_encode(['ok'=>$ok]);
  exit;
}

echo json_encode(['ok'=>false,'msg'=>'accion desconocida']);
