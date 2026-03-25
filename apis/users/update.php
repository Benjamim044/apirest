<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

include_once '../../config/database.php';
include_once '../../models/User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

$data = json_decode(file_get_contents("php://input"));

// valida JSON
if (!$data) {
    http_response_code(400);
    echo json_encode(["message" => "JSON inválido"]);
    exit;
}

// valida campos
if (
    !empty($data->id) &&
    !empty($data->peso) &&
    !empty($data->altura) &&
    !empty($data->cor_cabelo) &&
    !empty($data->cor_olho) &&
    !empty($data->etnia) &&
    !empty($data->personalidade)
) {

    $user->id = htmlspecialchars(strip_tags($data->id));
    $user->peso = htmlspecialchars(strip_tags($data->peso));
    $user->altura = htmlspecialchars(strip_tags($data->altura));
    $user->cor_cabelo = htmlspecialchars(strip_tags($data->cor_cabelo));
    $user->cor_olho = htmlspecialchars(strip_tags($data->cor_olho));
    $user->etnia = htmlspecialchars(strip_tags($data->etnia));
    $user->personalidade = htmlspecialchars(strip_tags($data->personalidade));

    if ($user->update()) {
        http_response_code(200);
        echo json_encode(["message" => "Usuário atualizado com sucesso"]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Erro ao atualizar usuário"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Dados incompletos"]);
}
