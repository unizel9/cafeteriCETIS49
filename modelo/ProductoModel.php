public function listarTodos(?string $q = null): array {
    $sql = "SELECT * FROM productos";
    $params = [];
    $types = '';

    if ($q) {
        $sql .= " WHERE nombre LIKE ? OR descripcion LIKE ?";
        $params[] = "%$q%";
        $params[] = "%$q%";
        $types = 'ss';
    }

    $sql .= " ORDER BY nombre ASC";

    $st = $this->db->prepare($sql);
    if (!$st) throw new RuntimeException('Error en prepare: ' . $this->db->error);

    if ($params) $st->bind_param($types, ...$params);

    $st->execute();
    $res = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $st->close();
    return $res;
}

public function obtener(int $id): ?array {
    $st = $this->db->prepare("SELECT * FROM productos WHERE id = ? LIMIT 1");
    if (!$st) throw new RuntimeException('Error en prepare: ' . $this->db->error);
    $st->bind_param('i', $id);
    $st->execute();
    $res = $st->get_result()->fetch_assoc();
    $st->close();
    return $res ?: null;
}

public function categorias(): array {
    $res = $this->db->query("SELECT DISTINCT categoria FROM productos WHERE categoria IS NOT NULL AND categoria <> '' ORDER BY categoria");
    $cats = [];
    while ($row = $res->fetch_assoc()) $cats[] = $row['categoria'];
    return $cats;
}
