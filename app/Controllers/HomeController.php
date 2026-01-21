<?php

namespace App\Controllers;

use App\Models\Trip;

/**
 * Contrôleur Home : page d’accueil (liste des trajets disponibles).
 */
class HomeController
{
    /** Affiche la liste des trajets futurs avec places disponibles. */
    public function index(): void
    {
        $trips = Trip::getAvailableTripsWithNames();

        $view = __DIR__ . '/../Views/home/index.php';
        require __DIR__ . '/../Views/layout.php';
    }
}
