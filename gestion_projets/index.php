<?php
require_once 'config/database.php';
// Autoload des contrôleurs
spl_autoload_register(function ($class) {
    if (file_exists('controller/' . $class . '.php')) {
        require_once 'controller/' . $class . '.php';
    }
});

// Routing basique
$action = isset($_GET['action']) ? $_GET['action'] : 'listProjets';

switch ($action) {
    case 'listProjets':
        $controller = new ProjetController();
        $controller->listProjets();
        break;
    case 'addProjet':
        $controller = new ProjetController();
        $controller->addProjet();
        break;
    case 'assignUser':
        $controller = new UtilisateurController();
        $controller->assignUser();
        break;
    default:
        header('HTTP/1.0 404 Not Found');
        echo 'Page non trouvée';
        break;
}
?>