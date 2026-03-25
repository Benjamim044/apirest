<?php
header("Access-Control-Allow-Origin: *");

// Define que a resposta será em formato JSON com codificação UTF-8
header("Content-Type: application/json; charset=UTF-8");

// Define quais métodos HTTP são permitidos neste endpoint
header("Access-Control-Allow-Methods: POST");

// Tempo (em segundos) que o navegador pode cachear as permissões CORS
header("Access-Control-Max-Age: 3600");

// Define quais cabeçalhos são permitidos na requisição
// Content-Type: permite envio de JSON
// Authorization: permite tokens de autenticação
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


// ========== IMPORTAÇÃO DE ARQUIVOS NECESSÁRIOS ==========
include_once '../../config/database.php';
include_once '../../models/User.php';

// ========== ESTABELECE CONEXÃO COM O BANCO ==========
$database = new Database();
$db = $database->getConnection();

// ========== INSTANCIA O OBJETO USER ==========
$user = new User($db);

// ========== RECEBE OS DADOS DA REQUISIÇÃO ==========
$data = json_decode(file_get_contents("php://input"));

//valida json
if(!$data) {
http_response_code(400);
echo json_encode(["message" => "JSON inválido."]);
exit();
}

// ========== VALIDAÇÃO E PROCESSAMENTO ==========
if (
    !empty($data->peso) &&
    !empty($data->altura) &&
    !empty($data->cor_cabelo) &&
    !empty($data->cor_olho) &&
    !empty($data->etnia) &&
    !empty($data->personalidade)
) {
    $user->peso = htmlspecialchars(strip_tags($data->peso));
    $user->altura = htmlspecialchars(strip_tags($data->altura));
    $user->cor_cabelo = htmlspecialchars(strip_tags($data->cor_cabelo));
    $user->cor_olho = htmlspecialchars(strip_tags($data->cor_olho));
    $user->etnia = htmlspecialchars(strip_tags($data->etnia));
    $user->personalidade = htmlspecialchars(strip_tags($data->personalidade));

    // ===== TENTA CRIAR O USUÁRIO NO BANCO =====
    if ($user->create()) {
        http_response_code(201);
        echo json_encode(array("message" => "Usuário criado com sucesso."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Não foi possível criar o usuário."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Dados incompletos. Verifique os campos obrigatórios."));
}
