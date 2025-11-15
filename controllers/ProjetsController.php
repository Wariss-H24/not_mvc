<?php
namespace controllers;
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/ProjectModel.php';
     class ProjetsController extends Controller {
        private $projectModel;
        public function __construct(){
          $this->projectModel = new \models\ProjectModel(); 
        }

         public function index(){
    //     $projects = [
    //       ['id' => 1, 'title' => 'Projet A', 'description' => 'Description du projet A', 'image' => 'project_a.jpg'],
    //       ['id' => 2, 'title' => 'Projet B', 'description' => 'Description du projet B', 'image' => 'project_b.jpg'],
    //       ['id' => 3, 'title' => 'Projet C', 'description' => 'Description du projet C', 'image' => 'project_c.jpg'],
    //   ];
    //Dans  $projects on va recuperer les projets depuis la base de données
             $projects= $this->projectModel->all();
              $this->view('projects' , ['projects' => $projects]);
       }
 }