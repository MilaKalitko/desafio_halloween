<?php
session_start();
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo 'Faltan datos.';
    exit;
}

try {
    // Verificar si ya existe
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE nombre = ?');
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo 'El usuario ya existe.';
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $pdo->prepare('INSERT INTO usuarios (nombre, clave) VALUES (?, ?)');
    $ins->execute([$username, $hash]);

    $user_id = $pdo->lastInsertId();
    $_SESSION['user'] = $username;
    $_SESSION['user_id'] = $user_id;

    header('Location: index.php');
    exit;
} catch (Exception $e) {
    echo 'Error al registrar usuario.';
    exit;
}

?>
