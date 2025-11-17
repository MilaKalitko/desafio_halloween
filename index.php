<?php
session_start();
require_once __DIR__ . '/conexion.php';

// Obtener usuario en sesión si existe
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

// Cargar disfraces desde la BD
try {
    $stmt = $pdo->prepare('SELECT id, nombre, descripcion, votos, foto FROM disfraces WHERE eliminado = 0 ORDER BY votos DESC');
    $stmt->execute();
    $disfraces = $stmt->fetchAll();
} catch (Exception $e) {
    $disfraces = [];
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Concurso de disfraces de Halloween</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="#disfraces-list">Ver Disfraces</a></li>
            <?php if (!$user): ?>
                <li><a href="index.php#registro" id="nav-registro">Registro</a></li>
                <li><a href="index.php#login" id="nav-login">Iniciar Sesión</a></li>
            <?php endif; ?>

            <?php if ($user === 'admin'): ?>
                <li><a href="admin.php">Panel de Administración</a></li>
            <?php endif; ?>
            <?php if ($user): ?>
                <li><strong style="color:#FF5722;">Hola, <?=htmlspecialchars($user) ?></strong></li>
                <li><a href="logout.php">Cerrar Sesión</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <header>
        <h1>Concurso de disfraces de Halloween</h1>
    </header>
    <main>
        <section id="disfraces-list" class="section">
            <h2>Disfraces</h2>
            <?php if (empty($disfraces)): ?>
                <p>No hay disfraces dados de alta aún.</p>
            <?php else: ?>
                <?php foreach ($disfraces as $d): ?>
                    <div class="disfraz">
                        <h3><?=htmlspecialchars($d['nombre']) ?></h3>
                        <p><?=nl2br(htmlspecialchars($d['descripcion'])) ?></p>
                        <?php if (!empty($d['foto']) && file_exists(__DIR__ . '/imagenes/' . $d['foto'])): ?>
                            <p><img src="imagenes/<?=urlencode($d['foto'])?>" width="100%" alt="<?=htmlspecialchars($d['nombre'])?>"></p>
                        <?php endif; ?>
                        <p>Votos: <span id="votos-<?= $d['id'] ?>"><?= (int)$d['votos'] ?></span></p>
                        <?php if ($user): ?>
                            <button class="votar" data-id="<?= $d['id'] ?>">Votar</button>
                        <?php else: ?>
                            <a href="#login">Inicia sesión para votar</a>
                        <?php endif; ?>
                    </div>
                    <hr>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <?php if (!$user):  ?>
            <section id="registro" class="section" style="display: none;">
                <h2>👻 Registro de Usuario</h2>
                <form action="procesar_registro.php" method="POST">
                    <label for="username">Nombre de Usuario:</label>
                    <input type="text" id="username" name="username" required>

                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>

                    <button type="submit">Registrarse</button>
                </form>
                <p>¿Ya tienes cuenta? <a href="#login">**Inicia Sesión aquí**</a></p>
            </section>

            <section id="login" class="section" style="display: none;">
                <h2>👤 Iniciar Sesión</h2>
                <form action="procesar_login.php" method="POST">
                    <label for="login-username">Nombre de Usuario:</label>
                    <input type="text" id="login-username" name="login-username" required>

                    <label for="login-password">Contraseña:</label>
                    <input type="password" id="login-password" name="login-password" required>

                    <button type="submit">Iniciar Sesión</button>
                </form>
                <p>¿Aún no tienes cuenta? <a href="#registro">**Regístrate aquí**</a></p>
            </section>
        <?php endif; ?>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const registroSection = document.getElementById('registro');
            const loginSection = document.getElementById('login');
            const navRegistro = document.getElementById('nav-registro');
            const navLogin = document.getElementById('nav-login');

            function showFormBasedOnHash() {
                const hash = window.location.hash;

                if (registroSection && loginSection) {
                    if (hash === '#registro') {
                        registroSection.style.display = 'block';
                        loginSection.style.display = 'none';
                    } else if (hash === '#login') {
                        registroSection.style.display = 'none';
                        loginSection.style.display = 'block';
                    } else {
                        registroSection.style.display = 'none';
                        loginSection.style.display = 'block';
                    }
                }
            }

            showFormBasedOnHash();
            window.addEventListener('hashchange', showFormBasedOnHash);

            if (navRegistro) {
                navRegistro.addEventListener('click', function(e) {
                    setTimeout(showFormBasedOnHash, 0);
                });
            }
            if (navLogin) {
                navLogin.addEventListener('click', function(e) {
                    setTimeout(showFormBasedOnHash, 0);
                });
            }
        });
    </script>
    <script src="js/script.js"></script>
</body>
</html>