<?php
session_start();
require_once __DIR__ . '/conexion.php';

// Solo admin puede agregar disfraces. Por simplicidad, el usuario 'admin' es administrador.
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    http_response_code(403);
    echo 'Acceso denegado. Solo administrador.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

$nombre = trim($_POST['disfraz-nombre'] ?? '');
$descripcion = trim($_POST['disfraz-descripcion'] ?? '');

if ($nombre === '' || $descripcion === '') {
    echo 'Faltan datos del disfraz.';
    exit;
}

$foto_nombre = '';
$foto_blob = null;
if (!empty($_FILES['disfraz-foto']) && $_FILES['disfraz-foto']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['disfraz-foto']['tmp_name'];
    $orig = basename($_FILES['disfraz-foto']['name']);
    $ext = pathinfo($orig, PATHINFO_EXTENSION);
    $safe = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', pathinfo($orig, PATHINFO_FILENAME));
    $foto_nombre = $safe . '_' . time() . '.' . $ext;
    $dest = __DIR__ . '/imagenes/' . $foto_nombre;
    if (!is_dir(__DIR__ . '/imagenes')) {
        mkdir(__DIR__ . '/imagenes', 0755, true);
    }
    if (!move_uploaded_file($tmp, $dest)) {
        $foto_nombre = '';
    } else {
        $foto_blob = file_get_contents($dest);
    }
}

try {
    $ins = $pdo->prepare('INSERT INTO disfraces (nombre, descripcion, votos, foto, foto_blob, eliminado) VALUES (?, ?, 0, ?, ?, 0)');
    $ins->execute([$nombre, $descripcion, $foto_nombre, $foto_blob]);
    header('Location: admin.php');
    exit;
} catch (Exception $e) {
    echo 'Error al guardar disfraz.';
    exit;
}

?>
