<?php
namespace models;

 class Connexion {
    
    private $dbhost;
    private $dbname;
    private $username;
    private $dbpass;

    public function __construct(){
        $this->dbhost = $_ENV['DB_HOST'];
        $this->dbname = $_ENV['DB_NAME'];
        $this->username = $_ENV['DB_USER'];
        $this->dbpass = $_ENV['DB_PASS'];
    }
    public function connect(){
        try {
            $dns = "mysql:host=$this->dbhost;dbname=$this->dbname;charset=utf8mb4";
            $conn = new \PDO($dns, $this->username, $this->dbpass);
            $conn->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE,  \PDO::FETCH_ASSOC);
            
            echo "Connexion réussie à la base de données.";
            return $conn;

        } catch (\PDOExeption $th) {
            echo "Erreur de connexion à la base de données : " . $th->getMessage();
            exit;
        }
    }
 }