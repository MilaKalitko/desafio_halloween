<?php
// Archivo de conexión a la base de datos usando PDO.
// Edita las variables de configuración según tu entorno XAMPP.
$db_host = '127.0.0.1';
$db_name = 'halloween';
$db_user = 'root';
$db_pass = '';

try {
	$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
	$pdo = new PDO($dsn, $db_user, $db_pass, [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES => false,
	]);
} catch (PDOException $e) {
	// En producción no mostrar detalles de error.
	http_response_code(500);
	echo 'Error de conexión a la base de datos.';
	exit;
}

?>
