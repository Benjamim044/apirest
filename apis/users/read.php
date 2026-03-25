<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../config/database.php';
include_once '../../models/User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

$stmt = $user->read();

$users_arr = array();
$users_arr["records"] = array();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $user_item = array(
        "id" => $row['id'],
        "peso" => $row['peso'],
        "altura" => $row['altura'],
        "cor_cabelo" => $row['cor_cabelo'],
        "cor_olho" => $row['cor_olho'],
        "etnia" => $row['etnia'],
        "personalidade" => $row['personalidade']
    );

    array_push($users_arr["records"], $user_item);
}

if (count($users_arr["records"]) > 0) {
    http_response_code(200);
    echo json_encode($users_arr);
} else {
    http_response_code(404);
    echo json_encode(["message" => "Nenhum usuário encontrado"]);
}
