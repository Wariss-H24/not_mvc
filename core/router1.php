<?php
namespace core;

class Router {
    //Pour chaque méthode HTTP, on aura un tableau associatif, où la clé sera le chemin (path) et la valeur sera le callback (fonction à exécuter) 
    // correspondant à cette route.
    // Exemple: 'GET' => [ '/' => 'homeController', '/about' => 'aboutController' ]
     private array  $routes = [
    "GET" => [],
    "POST" => []
 ];
 //Premet d'enregistrer une route pour la méthode GET
    public function get(string $path, callable $action) {
        $this->routes['GET'][$path] = $action;
    }
 //Premet d'enregistrer une route pour la méthode POST
    public function POST(string $path, callable $action) {
        $this->routes['POST'][$path] = $action;    
    }



 //Premet d'enregistrer une route pour la méthode 
  public function getRoutes(){
    return $this->routes;
  }

  public function resolver(string $method, string $path){
     $action = $this->routes[$method][$path] ;
       if (!is_callable($action)) {
        throw new \Exception("404 Not Found");
    }
    return $action();
 }
}
?>