<?php
namespace controllers;

     class Controller  {
        public function view($viewName, $data = []){
                       $projects = [
          ['id' => 1, 'title' => 'Projet A', 'description' => 'Description du projet A', 'image' => 'project_a.jpg'],
          ['id' => 2, 'title' => 'Projet B', 'description' => 'Description du projet B', 'image' => 'project_b.jpg'],
          ['id' => 3, 'title' => 'Projet C', 'description' => 'Description du projet C', 'image' => 'project_c.jpg'],
      ];
          extract($data);
            require __DIR__ . "/../views/pages/$viewName.php";
        }
    }