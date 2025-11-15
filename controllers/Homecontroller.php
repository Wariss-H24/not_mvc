<?php
namespace controllers;
    require_once __DIR__ . '/Controller.php';
    require_once __DIR__ . '/../models/ProjectModel.php';
     class Homecontroller extends Controller {


        private $homeModel ;

        public function __construct(){
            require_once __DIR__ . '/../models/ProjectModel.php';
            $this->homeModel = new \models\ProjectModel();
        }

        public function index(){
            
            $projects= $this->homeModel->getLastProjects();
            // require __DIR__ . '/../views/pages/home.php';
            $this->view('home', ['lastprojects' => $projects]);
        }
        public function about(){
            // require __DIR__ . '/../views/pages/about.php';
            $this->view('about');
        }
        public function contact(){
            // require __DIR__ . '/../views/pages/contact.php';
            $this->view('contact');
        }
    }


    
?>