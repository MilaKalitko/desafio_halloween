<?php
session_start();
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = trim($_POST['login-username'] ?? '');
$password = $_POST['login-password'] ?? '';

if ($username === '' || $password === '') {
    echo 'Faltan datos.';
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, clave FROM usuarios WHERE nombre = ?');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    if (!$row) {
        echo 'Usuario o contraseña incorrectos.';
        exit;
    }

    if (!password_verify($password, $row['clave'])) {
        echo 'Usuario o contraseña incorrectos.';
        exit;
    }

    // Login correcto
    $_SESSION['user'] = $username;
    $_SESSION['user_id'] = $row['id'];

    header('Location: index.php');
    exit;
} catch (Exception $e) {
    echo 'Error al iniciar sesión.';
    exit;
}

?>
