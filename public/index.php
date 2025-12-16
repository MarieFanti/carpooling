<?php
// Démarrer la session
session_start();

// Affichage des erreurs (développement)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Charger l'autoloader
require_once __DIR__ . '/../app/Core/Autoloader.php';
\App\Core\Autoloader::register();

// Charger le Router
$router = new \App\Core\Router();
$router->dispatch($_SERVER['REQUEST_URI']);