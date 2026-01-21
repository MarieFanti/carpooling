<?php

namespace App\Controllers;

use App\Models\Trip;

class HomeController
{
    public function index(): void
    {
        $trips = Trip::getAvailableTripsWithNames();

        $view = __DIR__ . '/../Views/home/index.php';
        require __DIR__ . '/../Views/layout.php';
    }
}