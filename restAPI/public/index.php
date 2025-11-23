<?php

header("Content-Type: application/json");

require_once __DIR__ . '/../app/Controllers/MahasiswaController.php';

$controller = new MahasiswaController();

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'] ?? '/', '/'));

// Helper untuk mengirim respon JSON
function response($data, $status = 200): never {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// Cek endpoint utama (hanya menerima endpoint /mahasiswa)
if ($request[0] !== 'mahasiswa') {
    response(["error" => "Endpoint tidak ditemukan."], 404);
}

// Menangkap input dari JSON atau form-data
function getInput(): mixed {
    if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
        return json_decode(file_get_contents("php://input"), true);
    }
    return $_POST;
}
// Routing berdasarkan metode HTTP
switch ($method) {
    case 'GET':
        if (isset($request[1])) {
            $controller->show($request[1]);
        } else {
            $controller->index();
        }
        break;

    case 'POST':
        $input = getInput();
        $controller->store($input);
        break;

    case 'PUT':
        $input = getInput();
        if (isset($request[1])) {
            $controller->update($request[1], $input);
        } else {
            response(["error" => "ID diperlukan untuk memperbarui data."], 400);
        }
        break;

    case 'DELETE':
        if (isset($request[1])) {
            $controller->destroy($request[1]);
        } else {
            response(["error" => "ID diperlukan untuk menghapus data."], 400);
        }
        break;

    default:
        response(["error" => "Metode tidak diizinkan."], 405);
}
