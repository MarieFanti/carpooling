<?php

namespace App\Controllers;

use App\Models\Trip;

/**
 * Class HomeController
 * Page d'accueil publique
 */
class HomeController
{
    public function index(): void
    {
        $trips = Trip::getAvailableTripsWithNames();

        $view = __DIR__ . '/../Views/home/index.php';
        require __DIR__ . '/../Views/layout.php';
    }
}
