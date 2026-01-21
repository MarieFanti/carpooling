<?php
session_start();
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
ini_set('html_errors', '0');   // IMPORTANT : empêche l'affichage en tableau HTML
error_reporting(E_ALL);
require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\UserController;
use App\Controllers\TripController;
use App\Controllers\AdminController;

$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'home':
        (new HomeController())->index();
        break;

    case 'login':
        (new UserController())->login();
        break;

    case 'logout':
        (new UserController())->logout();
        break;

    case 'trip-create':
        (new TripController())->create();
        break;

    case 'trip-details':
        (new TripController())->details();
        break;

    case 'trip-edit':
        (new TripController())->edit();
        break;

    case 'trip-delete':
        (new TripController())->delete();
        break;

    case 'admin-dashboard':
        (new AdminController())->dashboard();
        break;

    case 'users':
    (new AdminController())->users();
    break;

    case 'admin-agencies':
    (new AdminController())->agencies();
    break;

case 'admin-agency-create':
    (new AdminController())->agencyCreate();
    break;

case 'admin-agency-edit':
    (new AdminController())->agencyEdit();
    break;

case 'admin-agency-delete':
    (new AdminController())->agencyDelete();
    break;

case 'admin-trips':
    (new AdminController())->trips();
    break;

case 'admin-trip-delete':
    (new AdminController())->tripDelete();
    break;

    default:
        (new HomeController())->index();
        break;
}
