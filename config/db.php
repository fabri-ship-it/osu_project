<?php
// Iniciar sesión si aún no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cálculo dinámico de BASE_URL (compatible con Laragon .test y localhost/osu_project)
if (!defined('BASE_URL')) {
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
    $projectRoot = str_replace('\\', '/', realpath(dirname(__DIR__)));
    $basePath = str_ireplace($docRoot, '', $projectRoot);
    define('BASE_URL', rtrim($basePath, '/') . '/');
}

// Credenciales por defecto de MySQL en Laragon
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'osu_project';

// Desactivar excepciones automáticas para redirigir de forma controlada a error.php
mysqli_report(MYSQLI_REPORT_OFF);

// Conexión exclusiva mediante mysqli
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    header('Location: ' . BASE_URL . 'error.php?code=db');
    exit;
}

// Soporte completo para acentos y caracteres especiales
$conn->set_charset('utf8mb4');