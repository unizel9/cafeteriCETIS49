<?php
require_once __DIR__ . '/../config/Conexion.php';

class Pedido {
  private mysqli $db;
  public function __construct(){ $this->db = Conexion::conectar(); }

  public function listar(?string $estado=null): array {
    $sql = "SELECT id, nombre_cliente, email, telefono, total, estado, creado_en
            FROM pedidos";
    $types = ''; $params = [];
    if ($estado) { $sql .= " WHERE estado=?"; $types='s'; $params[]=$estado; }
    $sql .= " ORDER BY creado_en DESC";

    $st = $this->db->prepare($sql);
    if (!$st) throw new RuntimeException($this->db->error);
    if ($params) $st->bind_param($types, ...$params);
    $st->execute();
    $res = $st->get_result();
    $rows = $res?->fetch_all(MYSQLI_ASSOC) ?: [];
    $st->close();
    return $rows;
  }

  public function buscar(int $id): ?array {
    $st = $this->db->prepare("SELECT * FROM pedidos WHERE id=? LIMIT 1");
    if (!$st) throw new RuntimeException($this->db->error);
    $st->bind_param('i',$id);
    $st->execute();
    $res = $st->get_result();
    $row = $res?->fetch_assoc();
    $st->close();
    return $row ?: null;
  }

  public function items(int $pedido_id): array {
    $st = $this->db->prepare("SELECT producto_id, nombre, precio, cantidad, subtotal
                              FROM detalle_pedido WHERE pedido_id=?");
    if (!$st) throw new RuntimeException($this->db->error);
    $st->bind_param('i',$pedido_id);
    $st->execute();
    $res = $st->get_result();
    $rows = $res?->fetch_all(MYSQLI_ASSOC) ?: [];
    $st->close();
    return $rows;
  }

  public function setEstado(int $id, string $estado): bool {
    $permitidos = ['nuevo','preparacion','listo','entregado','cancelado'];
    if (!in_array($estado, $permitidos, true)) throw new InvalidArgumentException('Estado no válido');
    $st = $this->db->prepare("UPDATE pedidos SET estado=? WHERE id=?");
    if (!$st) throw new RuntimeException($this->db->error);
    $st->bind_param('si',$estado,$id);
    $ok = $st->execute();
    $st->close();
    return $ok;
  }

  public function eliminar(int $id): bool {
    $st = $this->db->prepare("DELETE FROM pedidos WHERE id=?");
    if (!$st) throw new RuntimeException($this->db->error);
    $st->bind_param('i',$id);
    $ok = $st->execute();
    $st->close();
    return $ok;
  }
}
