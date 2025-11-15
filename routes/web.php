<?php
namespace routes;
use core\Router;
require_once __DIR__ . '/../core/router.php';
$router = new Router();

$router->get('/', ['Homecontroller', 'index']);
$router->get('/about', ['Homecontroller', 'about']);
$router->get('/contact', ['Homecontroller', 'contact']);
$router->get('/projects', ['ProjetsController', 'index']);

// $router->get('/', function() {
//     require __DIR__ . '/../views/pages/home.php';
//     echo "La page home";
// });
// $router->get('/about', function() {
//     require __DIR__ . '/../views/pages/about.php';
// });
// $router->get('/contact', function() {
//     require __DIR__ . '/../views/pages/contact.php';
// });
// $router->get('/projects', function() {
//     require __DIR__ . '/../views/pages/projects.php';
// });
?>