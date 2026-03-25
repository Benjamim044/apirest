<?php

class Database
{

    private $host = "localhost";
    private $db_name = "apirest";
    private $username = "root";
    private $password = "";

    public $conn;

    public function getConnection()
    {

        $this->conn = null;

        try {

            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                $this->username,
                $this->password
            );

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // opcional (mas top)
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {

            http_response_code(500);
            echo json_encode(["message" => "Erro na conexão com o banco"]);
        }

        return $this->conn;
    }
}
