<?php
require_once __DIR__ . '/../modelo/Conexion.php';
$db = (new Conexion())->getPdo();
$accion = $_POST['accion'] ?? '';
header('Content-Type: application/json; charset=utf-8');

if($accion === 'act_prod'){
  $id = (int)$_POST['id'];
  $stock = (int)$_POST['stock'];
  $st = $db->prepare("UPDATE inventario_productos SET stock=? WHERE id=?");
  $ok = $st->execute([$stock,$id]);
  echo json_encode(['ok'=>$ok,'new_stock'=>$stock]);
  exit;
}
if($accion === 'act_ing'){
  $id = (int)$_POST['id'];
  $stock = (float)$_POST['stock'];
  $st = $db->prepare("UPDATE inventario_ingredientes SET stock=? WHERE id=?");
  $ok = $st->execute([$stock,$id]);
  $s = $db->prepare("SELECT unidad FROM inventario_ingredientes WHERE id=?");
  $s->execute([$id]);
  $u = $s->fetchColumn();
  echo json_encode(['ok'=>$ok,'new_stock'=>$stock,'unidad'=>$u]);
  exit;
}
echo json_encode(['ok'=>false,'msg'=>'accion desconocida']);
