<?php
require_once __DIR__ . '/../vendor/autoload.php';
// Charger les variables d'environnement
//use Dotenv\Dotenv;
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
//loader les variables d'environnement
//dotenv est une instance de la classe Dotenv
$dotenv->load();


$method = $_SERVER["REQUEST_METHOD"];
$path= parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH); 
require_once __DIR__ . '/../routes/web.php';
$routes = $router->getRoutes();

$router->dispatch($method, $path);

?>