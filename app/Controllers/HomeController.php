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
        // Récupération des trajets futurs avec noms des agences et infos contact
       $trips = Trip::getAvailableTripsWithNames();

        // Affichage de la vue
        require __DIR__ . '/../Views/home/index.php';
    }
}
