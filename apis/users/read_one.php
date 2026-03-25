<?php
// ========== CONFIGURAÇÃO DE HEADERS (CORS) ==========
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// ========== IMPORTAÇÃO DE ARQUIVOS NECESSÁRIOS ==========
include_once '../../config/database.php';
include_once '../../models/User.php';

// ========== ESTABELECE CONEXÃO COM O BANCO ==========
$database = new Database();
$db = $database->getConnection();

// ========== INSTANCIA O OBJETO USER ==========
$user = new User($db);

// ========== CAPTURA O ID DA URL ==========
$user->id = isset($_GET['id']) ? $_GET['id'] : die();

// ========== BUSCA O USUÁRIO NO BANCO ==========
if($user->readOne()) {
    $user_arr = array(
        "id" => $user->id,              // ID do usuário
        "peso" => $user->peso,          // Peso do usuário
        "altura" => $user->altura,      // Altura do usuário
        "cor_cabelo" => $user->cor_cabelo, // Cor do cabelo do usuário
        "cor_olho" => $user->cor_olho,  // Cor dos olhos do usuário
        "etnia" => $user->etnia,         // Etnia do usuário
        "personalidade" => $user->personalidade // Personalidade do usuário
    );
    http_response_code(200);
    echo json_encode($user_arr);
    
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Usuário não encontrado."));
}
?>