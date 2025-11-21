<?php
// modelo/Estadisticas.php
require_once __DIR__ . '/../config/Conexion.php';

class Estadisticas {

    // Total ventas en un rango de fechas
    public static function totalVentasPorFecha(string $desde, string $hasta): float {
        $db = Conexion::conectar();

        $sql = "SELECT SUM(total) AS total 
                FROM pedidos 
                WHERE creado_en BETWEEN ? AND ?";
        $stmt = $db->prepare($sql);
        if (!$stmt) throw new RuntimeException("Error en prepare(): " . $db->error);

        $stmt->bind_param("ss", $desde, $hasta);
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();

        $stmt->close();
        $db->close();

        return $total ? (float)$total : 0.0;
    }

    // Total pedidos de hoy
    public static function totalPedidosHoy(): array {
        $db = Conexion::conectar();
        $hoy = date('Y-m-d');

        $stmt = $db->prepare("SELECT COUNT(*) AS pedidos, SUM(total) AS total 
                              FROM pedidos 
                              WHERE DATE(creado_en)=?");
        if (!$stmt) throw new RuntimeException("Error en prepare(): " . $db->error);

        $stmt->bind_param('s', $hoy);
        $stmt->execute();
        $stmt->bind_result($pedidos, $total);
        $stmt->fetch();

        $stmt->close();
        $db->close();

        return [
            'pedidos' => (int)($pedidos ?? 0),
            'total'   => (float)($total ?? 0)
        ];
    }

    // Top productos vendidos (cantidad total)
    public static function topProductos(int $limit = 5): array {
        $db = Conexion::conectar();
        $sql = "SELECT p.nombre, SUM(d.cantidad) AS vendidos
                FROM detalle_pedido d
                JOIN productos p ON p.id=d.producto_id
                GROUP BY p.id
                ORDER BY vendidos DESC
                LIMIT ?";
        $stmt = $db->prepare($sql);
        if (!$stmt) throw new RuntimeException("Error en prepare(): " . $db->error);

        $stmt->bind_param('i', $limit);
        $stmt->execute();
        $res = $stmt->get_result();

        $rows = [];
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }

        $stmt->close();
        $db->close();
        return $rows;
    }
}
