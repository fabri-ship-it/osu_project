<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('BASE_URL')) {
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
    $projectRoot = str_replace('\\', '/', realpath(dirname(__DIR__)));
    $basePath = str_ireplace($docRoot, '', $projectRoot);
    define('BASE_URL', rtrim($basePath, '/') . '/');
}

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'osu_project';

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    header('Location: ' . BASE_URL . 'error.php?code=db');
    exit;
}

$conn->set_charset('utf8mb4');