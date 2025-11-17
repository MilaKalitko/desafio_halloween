<?php
session_start();
require_once __DIR__ . '/conexion.php';

if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    http_response_code(403);
    echo 'Acceso denegado.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$action = $_POST['action'] ?? '';

if ($id <= 0) {
    header('Location: admin.php');
    exit;
}

try {
    if ($action === 'toggle_eliminar') {
        // Obtener estado actual
        $stmt = $pdo->prepare('SELECT eliminado FROM disfraces WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            $new = $row['eliminado'] ? 0 : 1;
            $upd = $pdo->prepare('UPDATE disfraces SET eliminado = ? WHERE id = ?');
            $upd->execute([$new, $id]);
        }
    }
} catch (Exception $e) {
    // Ignorar y redirigir
}

header('Location: admin.php');
exit;

?>
