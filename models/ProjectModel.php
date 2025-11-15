<?php
namespace models;
require_once __DIR__ . '/Connexion.php';

    class ProjectModel {
      private $connexion;

        public function __construct(){
            $this->connexion = new Connexion();
        }

        public function  all(){
            //se connecter à la base de données
           $conn = $this->connexion->connect();
           //recuperer tous les projets de la base de données
            $stmt = $conn->query("SELECT * FROM projects ORDER BY created_at ");
            
            return $stmt->fetchAll();
        }
        
        public function  getLastProjects(){
           $conn = $this->connexion->connect();
            $stmt = $conn->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 3");
            return $stmt->fetchAll();
        }
    }