<?php

header("Content-Type: application/json");

require_once __DIR__ . '/../app/Controllers/UserController.php';

$controller = new UserController();
$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['REQUEST_URI'], '/'));

// Helper untuk mengirim respons JSON
function response($data, $status = 200): never {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

if ($request[2] == 'user') {
    if ($method == 'GET') {
        if (isset($request[3])) {
            $result = $controller->show($request[3]);
            response($result);
        } else {
            $result = $controller->index();
            response($result);
        }
    } else {
        response(["error" => "Metode tidak didukung"], 405);
    }
} else {
    response(["error" => "Endpoint tidak ditemukan"], 404);
}
