<?php
// JSON endpoint for the React app (read-only).
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');   // allows the Vite dev server (localhost:5173)

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Equipment.php';

try {
    $model = new Equipment(Database::connect());
    echo json_encode(['items' => $model->all()]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Could not load inventory.']);
}
