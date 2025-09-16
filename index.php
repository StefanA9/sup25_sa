<?php
require_once 'config.php';

// Osnovno rutiranje
$stranica = isset($_GET['stranica']) ? $_GET['stranica'] : 'pocetna';
$akcija = isset($_GET['akcija']) ? $_GET['akcija'] : 'index';

// Mapiranje zahteva na kontrolere
$controllerName = ucfirst($stranica) . 'Controller';
$controllerFile = 'controllers/' . $controllerName . '.php';

if(file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName($db);
    if(method_exists($controller, $akcija)) {
        $controller->$akcija();
    } else {
        die("Akcija ne postoji: 404");
    }
} else {
    die("Stranica nije pronađena: 404");
}
?>