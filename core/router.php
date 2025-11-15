<?php
namespace core;

class Router {
    //Pour chaque méthode HTTP, on aura un tableau associatif, où la clé sera le chemin (path) et la valeur sera le callback (fonction à exécuter) 
    // correspondant à cette route.
    // Exemple: 'GET' => [ '/' => 'homeController', '/about' => 'aboutController' ]
     private array  $routes = [
    "GET" => ['/' => ['c', 'action']],
    "POST" => []
 ];
 //Premet d'enregistrer une route pour la méthode GET
    public function get(string $path, array $action) {
        $this->routes['GET'][$path] = $action;
    }
 //Premet d'enregistrer une route pour la méthode POST
    public function POST(string $path, array $action) {
        $this->routes['POST'][$path] = $action;    
    }



 //Premet d'enregistrer une route pour la méthode 
  public function getRoutes(){
    return $this->routes;
  }

  public function resolver(string $method, string $path){
     $pathkeyvalue = $this->routes[$method][$path] ;
   //   var_dump($pathkeyvalue);
   //   exit;
      //  if (!is_callable($secondemember)) {
      //   throw new \Exception("404 Not Found");
        return $pathkeyvalue;
      }

      //Le dispatcher fait appel au controller et à l'action et le lance 
      //le resolver est utilisé par le dispatcher pour obtenir le controller et l'action
   public function dispatch(string $method, string $path){

      //qui renvoi le controller et laction (resolevr)
      $pathkeyvalue = $this->resolver($method,$path);

       if($pathkeyvalue){
         [$controllerName, $actionName] = $pathkeyvalue;

         //Fully qualified name du controller
         //Nom complet du controller avec son namespace
         $nomComplet = "controllers\\$controllerName";
         //importation dnamique du controller 
         require_once __DIR__ . "/../controllers/$controllerName.php";
         //Instanciation du controller
         $controller = new $nomComplet();
         //Appel de l'action
         return $controller->$actionName();

       }
   }
 }

?>