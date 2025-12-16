<?php
namespace App\Controllers;

use App\Models\Trajet;

class HomeController
{
    public function index()
    {
        // Exemple : récupérer tous les trajets disponibles
        $trajets = Trajet::getAvailableTrajets();

        // Afficher la vue
        require __DIR__ . '/../Views/home/index.php';
    }
}