<?php
require_once __DIR__ . '/../config/Conexion.php';

class Producto {
  private mysqli $db;
  public function __construct(){ $this->db = Conexion::conectar(); }

  public function listar(?string $q = null, ?string $cat = null): array {
    $sql = "SELECT * FROM productos WHERE 1";
    $params = [];
    $types  = '';
    if ($q)   { $sql .= " AND (nombre LIKE CONCAT('%',?,'%') OR categoria LIKE CONCAT('%',?,'%'))"; $params[]=$q; $params[]=$q; $types.='ss'; }
    if ($cat) { $sql .= " AND categoria=?"; $params[]=$cat; $types.='s'; }
    $sql .= " ORDER BY creado_en DESC";

    $st = $this->db->prepare($sql);
    if (!$st) throw new RuntimeException($this->db->error);
    if ($params) { $st->bind_param($types, ...$params); }
    $st->execute();
    $res = $st->get_result();
    $rows = $res?->fetch_all(MYSQLI_ASSOC) ?: [];
    $st->close();
    return $rows;
  }

  public function buscar(int $id): ?array {
    $st = $this->db->prepare("SELECT * FROM productos WHERE id=? LIMIT 1");
    if (!$st) throw new RuntimeException($this->db->error);
    $st->bind_param('i', $id);
    $st->execute();
    $res = $st->get_result();
    $row = $res?->fetch_assoc();
    $st->close();
    return $row ?: null;
  }

  // TIPOS CORRECTOS: sssdsi
  public function crear(array $p): bool {
    $sql = "INSERT INTO productos (nombre, descripcion, categoria, precio, imagen_url, activo)
            VALUES (?,?,?,?,?,?)";
    $st  = $this->db->prepare($sql);
    if (!$st) throw new RuntimeException($this->db->error);

    $nombre = (string)trim($p['nombre'] ?? '');
    $desc   = (string)trim($p['descripcion'] ?? '');
    $cat    = (string)trim($p['categoria'] ?? '');
    $precio = (float)($p['precio'] ?? 0);         // d
    $img    = (string)trim($p['imagen_url'] ?? '');
    $activo = (int)($p['activo'] ?? 1);           // i

    $st->bind_param('sssdsi', $nombre, $desc, $cat, $precio, $img, $activo);
    $ok = $st->execute();
    $st->close();
    return $ok;
  }

  // TIPOS CORRECTOS: sssdsii  (agrega el id al final)
  public function actualizar(int $id, array $p): bool {
    $sql = "UPDATE productos
            SET nombre=?, descripcion=?, categoria=?, precio=?, imagen_url=?, activo=?
            WHERE id=?";
    $st  = $this->db->prepare($sql);
    if (!$st) throw new RuntimeException($this->db->error);

    $nombre = (string)trim($p['nombre'] ?? '');
    $desc   = (string)trim($p['descripcion'] ?? '');
    $cat    = (string)trim($p['categoria'] ?? '');
    $precio = (float)($p['precio'] ?? 0);         // d
    $img    = (string)trim($p['imagen_url'] ?? '');
    $activo = (int)($p['activo'] ?? 0);           // i

    $st->bind_param('sssdsii', $nombre, $desc, $cat, $precio, $img, $activo, $id);
    $ok = $st->execute();
    $st->close();
    return $ok;
  }

  public function eliminar(int $id): bool {
    $st = $this->db->prepare("DELETE FROM productos WHERE id=?");
    if (!$st) throw new RuntimeException($this->db->error);
    $st->bind_param('i', $id);
    $ok = $st->execute();
    $st->close();
    return $ok;
  }

  public function setActivo(int $id, int $activo): bool {
    $st = $this->db->prepare("UPDATE productos SET activo=? WHERE id=?");
    if (!$st) throw new RuntimeException($this->db->error);
    $st->bind_param('ii', $activo, $id);
    $ok = $st->execute();
    $st->close();
    return $ok;
  }

  public function categorias(): array {
    $res = $this->db->query("SELECT DISTINCT categoria FROM productos WHERE categoria IS NOT NULL AND categoria<>'' ORDER BY categoria");
    $cats = [];
    while ($row = $res->fetch_assoc()) $cats[] = $row['categoria'];
    return $cats;
  }
}
