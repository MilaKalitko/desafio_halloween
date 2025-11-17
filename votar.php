<?php
session_start();
require_once __DIR__ . '/conexion.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'msg' => 'Método no permitido']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['ok' => false, 'msg' => 'Debes iniciar sesión para votar.']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$disfraz_id = isset($_POST['disfraz_id']) ? (int)$_POST['disfraz_id'] : 0;

if ($disfraz_id <= 0) {
    echo json_encode(['ok' => false, 'msg' => 'Disfraz inválido.']);
    exit;
}

try {
    // Verificar voto duplicado
    $stmt = $pdo->prepare('SELECT id FROM votos WHERE id_usuario = ? AND id_disfraz = ?');
    $stmt->execute([$user_id, $disfraz_id]);
    if ($stmt->fetch()) {
        echo json_encode(['ok' => false, 'msg' => 'Ya votaste este disfraz.']);
        exit;
    }

    // Insertar voto
    $ins = $pdo->prepare('INSERT INTO votos (id_usuario, id_disfraz) VALUES (?, ?)');
    $ins->execute([$user_id, $disfraz_id]);

    // Actualizar contador
    $upd = $pdo->prepare('UPDATE disfraces SET votos = votos + 1 WHERE id = ?');
    $upd->execute([$disfraz_id]);

    // Obtener nuevo conteo
    $stmt2 = $pdo->prepare('SELECT votos FROM disfraces WHERE id = ?');
    $stmt2->execute([$disfraz_id]);
    $row = $stmt2->fetch();
    $votos = $row ? (int)$row['votos'] : 0;

    echo json_encode(['ok' => true, 'votos' => $votos]);
    exit;
} catch (Exception $e) {
    echo json_encode(['ok' => false, 'msg' => 'Error de servidor.']);
    exit;
}

?>
