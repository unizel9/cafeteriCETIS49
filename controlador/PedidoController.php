<?php
// controlador/PedidoController.php
require_once __DIR__ . '/../config/conexion.php';

header('Content-Type: application/json; charset=utf-8');

// Conexión usando la clase de config/conexion.php (mysqli)
try {
    $db = Conexion::conectar();  // 👈 este método sí existe en tu proyecto
} catch (Throwable $e) {
    echo json_encode([
        'ok'  => false,
        'msg' => 'Error de conexión a la BD: ' . $e->getMessage()
    ]);
    exit;
}

$accion = $_REQUEST['accion'] ?? '';

// ===================== DETALLE DEL PEDIDO =====================
if ($accion === 'detalle') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['ok' => false, 'msg' => 'ID inválido']);
        exit;
    }

    $sql = "SELECT * FROM pedidos_detalle WHERE id_pedido = ?";
    $st  = $db->prepare($sql);
    if (!$st) {
        echo json_encode(['ok' => false, 'msg' => 'Error en prepare: ' . $db->error]);
        exit;
    }

    $st->bind_param('i', $id);
    $st->execute();
    $res   = $st->get_result();
    $items = $res->fetch_all(MYSQLI_ASSOC);
    $st->close();

    echo json_encode(['ok' => true, 'items' => $items]);
    exit;
}

// ===================== ACTUALIZAR ESTADO / SURTIDO =====================
if ($accion === 'actualizar') {
    $id      = (int)($_POST['id'] ?? 0);
    $estado  = $_POST['estado'] ?? 'pendiente_pago';
    $surtido = (int)($_POST['surtido'] ?? 1);

    if ($id <= 0) {
        echo json_encode(['ok' => false, 'msg' => 'ID inválido']);
        exit;
    }

    $sql = "UPDATE pedidos SET estado = ?, surtido = ? WHERE id = ?";
    $st  = $db->prepare($sql);
    if (!$st) {
        echo json_encode(['ok' => false, 'msg' => 'Error en prepare: ' . $db->error]);
        exit;
    }

    $st->bind_param('sii', $estado, $surtido, $id);
    $ok = $st->execute();
    $st->close();

    // Si pasó a 'listo' -> marcar alerta_enviada = 0
    if ($ok && $estado === 'listo') {
        $sql2 = "UPDATE pedidos SET alerta_enviada = 0 WHERE id = ?";
        $st2  = $db->prepare($sql2);
        if ($st2) {
            $st2->bind_param('i', $id);
            $st2->execute();
            $st2->close();
        }
    }

    echo json_encode(['ok' => (bool)$ok]);
    exit;
}

// ===================== ENVIAR ALERTA =====================
if ($accion === 'alerta') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['ok' => false, 'msg' => 'ID inválido']);
        exit;
    }

    // Obtener numero_control
    $sql = "SELECT numero_control FROM pedidos WHERE id = ?";
    $st  = $db->prepare($sql);
    if (!$st) {
        echo json_encode(['ok' => false, 'msg' => 'Error en prepare: ' . $db->error]);
        exit;
    }

    $st->bind_param('i', $id);
    $st->execute();
    $res = $st->get_result();
    $p   = $res->fetch_assoc();
    $st->close();

    if (!$p) {
        echo json_encode(['ok' => false, 'msg' => 'Pedido no existe']);
        exit;
    }

    // Marcar alerta_enviada = 1
    $sql2 = "UPDATE pedidos SET alerta_enviada = 1 WHERE id = ?";
    $st2  = $db->prepare($sql2);
    if (!$st2) {
        echo json_encode(['ok' => false, 'msg' => 'Error en prepare: ' . $db->error]);
        exit;
    }

    $st2->bind_param('i', $id);
    $st2->execute();
    $st2->close();

    // Aquí podrías integrar correo/SMS, etc.
    echo json_encode(['ok' => true]);
    exit;
}

// ===================== MARCAR PAGO =====================
if ($accion === 'marcar_pago') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['ok' => false, 'msg' => 'ID inválido']);
        exit;
    }

    $sql = "UPDATE pedidos SET estado = 'espera' WHERE id = ?";
    $st  = $db->prepare($sql);
    if (!$st) {
        echo json_encode(['ok' => false, 'msg' => 'Error en prepare: ' . $db->error]);
        exit;
    }

    $st->bind_param('i', $id);
    $st->execute();
    $st->close();

    echo json_encode(['ok' => true]);
    exit;
}

// ===================== ACCIÓN DESCONOCIDA =====================
echo json_encode(['ok' => false, 'msg' => 'acción desconocida']);
