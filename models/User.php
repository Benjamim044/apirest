<?php

class User
{

    private $conn;
    private $table_name = "users";

    public $id;
    public $peso;
    public $altura;
    public $cor_cabelo;
    public $cor_olho;
    public $etnia;
    public $personalidade;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    function create()
    {

        $query = "INSERT INTO " . $this->table_name . " 
                  SET peso=:peso, altura=:altura, cor_cabelo=:cor_cabelo, cor_olho=:cor_olho, etnia=:etnia, personalidade=:personalidade";

        $stmt = $this->conn->prepare($query);

        $this->peso = htmlspecialchars(strip_tags($this->peso));
        $this->altura = htmlspecialchars(strip_tags($this->altura));
        $this->cor_cabelo = htmlspecialchars(strip_tags($this->cor_cabelo));
        $this->cor_olho = htmlspecialchars(strip_tags($this->cor_olho));
        $this->etnia = htmlspecialchars(strip_tags($this->etnia));
        $this->personalidade = htmlspecialchars(strip_tags($this->personalidade));

        $stmt->bindParam(":peso", $this->peso);
        $stmt->bindParam(":altura", $this->altura);
        $stmt->bindParam(":cor_cabelo", $this->cor_cabelo);
        $stmt->bindParam(":cor_olho", $this->cor_olho);
        $stmt->bindParam(":etnia", $this->etnia);
        $stmt->bindParam(":personalidade", $this->personalidade);

        return $stmt->execute();
    }

    function read()
    {

        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    function readOne()
    {

        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->id = $row['id'];
            $this->peso = $row['peso'];
            $this->altura = $row['altura'];
            $this->cor_cabelo = $row['cor_cabelo'];
            $this->cor_olho = $row['cor_olho'];
            $this->etnia = $row['etnia'];
            $this->personalidade = $row['personalidade'];
            return true;
        }

        return false;
    }

    function update()
    {

        $query = "UPDATE " . $this->table_name . "
                  SET peso = :peso, altura = :altura, cor_cabelo = :cor_cabelo, cor_olho = :cor_olho, etnia = :etnia, personalidade = :personalidade
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $this->peso = htmlspecialchars(strip_tags($this->peso));
        $this->altura = htmlspecialchars(strip_tags($this->altura));
        $this->cor_cabelo = htmlspecialchars(strip_tags($this->cor_cabelo));
        $this->cor_olho = htmlspecialchars(strip_tags($this->cor_olho));
        $this->etnia = htmlspecialchars(strip_tags($this->etnia));
        $this->personalidade = htmlspecialchars(strip_tags($this->personalidade));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':peso', $this->peso);
        $stmt->bindParam(':altura', $this->altura);
        $stmt->bindParam(':cor_cabelo', $this->cor_cabelo);
        $stmt->bindParam(':cor_olho', $this->cor_olho);
        $stmt->bindParam(':etnia', $this->etnia);
        $stmt->bindParam(':personalidade', $this->personalidade);
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }

    function delete()
    {

        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";

        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(1, $this->id);

        return $stmt->execute();
    }
}
