<?php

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

    default:
        (new HomeController())->index();
        break;
}
