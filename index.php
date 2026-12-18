<?php
// Front controller: index.php?action=index|create|store|edit|update|destroy
session_start();
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Equipment.php';
require_once __DIR__ . '/controllers/EquipmentController.php';

$allowed = ['index', 'create', 'store', 'edit', 'update', 'destroy'];
$action  = $_GET['action'] ?? 'index';
if (!in_array($action, $allowed, true)) { http_response_code(404); exit('Page not found.'); }

try {
    $controller = new EquipmentController(new Equipment(Database::connect()));
    $controller->$action();
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo '<h3>Service temporarily unavailable. Please try again later.</h3>';
}
