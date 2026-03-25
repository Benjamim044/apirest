<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

include_once '../../config/database.php';
include_once '../../models/User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

$data = json_decode(file_get_contents("php://input"));

// ✅ valida JSON
if (!$data) {
    http_response_code(400);
    echo json_encode(["message" => "JSON inválido"]);
    exit;
}

// valida ID
if (!empty($data->id)) {

    $user->id = htmlspecialchars(strip_tags($data->id));

    if ($user->delete()) {
        http_response_code(200);
        echo json_encode(["message" => "Usuário deletado com sucesso"]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Erro ao deletar usuário"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID não fornecido"]);
}
