<?php
session_start();
require_once __DIR__ . '/conexion.php';

// Solo admin
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    http_response_code(403);
    echo 'Acceso denegado. Inicia sesión como administrador.';
    exit;
}

// Cargar disfraces
$stmt = $pdo->prepare('SELECT id, nombre, descripcion, votos, foto, eliminado FROM disfraces ORDER BY id DESC');
$stmt->execute();
$disfraces = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Admin - Concurso Halloween</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Volver</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>
    <main>
        <section class="section">
            <h2>Agregar Disfraz</h2>
            <form action="procesar_disfraz.php" method="POST" enctype="multipart/form-data">
                <label for="disfraz-nombre">Nombre del Disfraz:</label>
                <input type="text" id="disfraz-nombre" name="disfraz-nombre" required>

                <label for="disfraz-descripcion">Descripción:</label>
                <textarea id="disfraz-descripcion" name="disfraz-descripcion" required></textarea>

                <label for="disfraz-foto">Foto:</label>
                <input type="file" id="disfraz-foto" name="disfraz-foto">

                <button type="submit">Agregar Disfraz</button>
            </form>
        </section>

        <section class="section">
            <h2>Disfraces existentes</h2>
            <?php if (empty($disfraces)): ?>
                <p>No hay disfraces.</p>
            <?php else: ?>
                <?php foreach ($disfraces as $d): ?>
                    <div class="disfraz">
                        <h3><?=htmlspecialchars($d['nombre'])?> <?php if ($d['eliminado']) echo '(eliminado)'; ?></h3>
                        <p><?=nl2br(htmlspecialchars($d['descripcion']))?></p>
                        <p>Votos: <?= (int)$d['votos'] ?></p>
                        <?php if (!empty($d['foto']) && file_exists(__DIR__ . '/imagenes/' . $d['foto'])): ?>
                            <p><img src="imagenes/<?=urlencode($d['foto'])?>" width="150" alt="<?=htmlspecialchars($d['nombre'])?>"></p>
                        <?php endif; ?>
                        <form action="admin_actions.php" method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $d['id'] ?>">
                            <button name="action" value="toggle_eliminar"><?= $d['eliminado'] ? 'Restaurar' : 'Eliminar' ?></button>
                        </form>
                    </div>
                    <hr>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
