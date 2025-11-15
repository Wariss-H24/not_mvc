<?php
$method = $_SERVER["REQUEST_METHOD"];
$path= parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH); 

echo "<br>";

if ($method === "GET" && $path === "/") {
    echo "page home";
    require __DIR__ . '/../views/pages/home.php';
} elseif ($method === "GET" && $path === "/about") {
    require __DIR__ . '/../views/pages/about.php';
} elseif ($method === "GET" && $path === "/contact") {
    require __DIR__ . '/../views/pages/contact.php';
} else {
    http_response_code(404);
}

echo "Hello, welcome to Tech For All!";

?>