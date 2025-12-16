<?php
// Activer l'affichage des erreurs 
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Autoload Composer
require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\TrajetController;

// router basé sur l'URL
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;

        
    case 'trajet_create':
        $controller = new TrajetController();
        $controller->create();
        break;

    case 'trajet_edit':
        $controller = new TrajetController();
        $controller->edit();
        break;
    
    case 'trajet_delete':
        $controller = new \App\Controllers\TrajetController();
        $controller->delete();
        break;

    case 'login':
        $controller = new \App\Controllers\UserController();
        $controller->login();
        break;

    case 'logout':
        $controller = new \App\Controllers\UserController();
        $controller->logout();
        break;

    case 'profile':
        $controller = new \App\Controllers\UserController();
        $controller->profile();
        break;

        case 'admin_dashboard':
    $controller = new \App\Controllers\AdminController();
    $controller->dashboard();
    break;

    case 'admin_users':
        $controller = new \App\Controllers\AdminController();
        $controller->users();
        break;

    case 'admin_agencies':
        $controller = new \App\Controllers\AdminController();
        $controller->agencies();
        break;

    case 'admin_save_agency':
        $controller = new \App\Controllers\AdminController();
        $controller->saveAgence();
        break;

    case 'admin_delete_agency':
        $controller = new \App\Controllers\AdminController();
        $controller->deleteAgence();
        break;

    case 'admin_trajets':
        $controller = new \App\Controllers\AdminController();
        $controller->trajets();
        break;

    case 'admin_delete_trajet':
        $controller = new \App\Controllers\AdminController();
        $controller->deleteTrajet();
        break;

    case 'trajet_details':
        $controller = new \App\Controllers\TrajetController();
        $controller->details();
        break;

    default:
        echo "Page non trouvée";
        break;
}