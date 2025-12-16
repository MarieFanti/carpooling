<?php
namespace App\Controllers;

use App\Models\Trajet;

class TrajetController
{
    public function create()
    {
        session_start();

        // Vérifie que l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'agence_depart' => $_POST['agence_depart'] ?? '',
                'agence_arrivee' => $_POST['agence_arrivee'] ?? '',
                'date_depart' => $_POST['date_depart'] ?? '',
                'date_arrivee' => $_POST['date_arrivee'] ?? '',
                'places_total' => (int)($_POST['places_total'] ?? 0),
                'places_disponibles' => (int)($_POST['places_total'] ?? 0),
                'contact_nom' => $_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom'],
                'contact_email' => $_SESSION['user']['email'],
                'contact_tel' => $_POST['contact_tel'] ?? ''
            ];

            // Validation simple
            if ($data['agence_depart'] === $data['agence_arrivee']) {
                $errors[] = "L'agence de départ et d'arrivée doivent être différentes.";
            }

            if ($data['date_depart'] >= $data['date_arrivee']) {
                $errors[] = "La date d'arrivée doit être après la date de départ.";
            }

            if ($data['places_total'] <= 0) {
                $errors[] = "Le nombre de places doit être supérieur à 0.";
            }

            if (empty($errors)) {
                Trajet::create($data);
                header('Location: index.php?page=home');
                exit;
            }
        }

        require __DIR__ . '/../Views/trajet/create.php';
    }

     public function edit()
    {
        session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?page=home');
            exit;
        }

        $trajet = Trajet::getById($id);

        // Vérifier que l'utilisateur est l'auteur
        if ($trajet['contact_email'] !== $_SESSION['user']['email']) {
            echo "Accès refusé.";
            exit;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'agence_depart' => $_POST['agence_depart'],
                'agence_arrivee' => $_POST['agence_arrivee'],
                'date_depart' => $_POST['date_depart'],
                'date_arrivee' => $_POST['date_arrivee'],
                'places_total' => (int)$_POST['places_total'],
                'places_disponibles' => (int)$_POST['places_total'],
                'contact_tel' => $_POST['contact_tel']
            ];

            // Validation
            if ($data['agence_depart'] === $data['agence_arrivee']) {
                $errors[] = "L'agence de départ et d'arrivée doivent être différentes.";
            }

            if ($data['date_depart'] >= $data['date_arrivee']) {
                $errors[] = "La date d'arrivée doit être après la date de départ.";
            }

            if ($data['places_total'] <= 0) {
                $errors[] = "Le nombre de places doit être supérieur à 0.";
            }

            if (empty($errors)) {
                Trajet::update($id, $data);
                header('Location: index.php?page=home');
                exit;
            }
        }

        require __DIR__ . '/../Views/trajet/edit.php';
    }

    public function delete()
    {
        session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?page=home');
            exit;
        }

        $trajet = Trajet::getById($id);

        // Vérifier que l'utilisateur est l'auteur
        if ($trajet['contact_email'] === $_SESSION['user']['email']) {
            Trajet::delete($id);
        }

        header('Location: index.php?page=home');
        exit;
    }

    public function details()
{
    session_start();
    $id = $_GET['id'] ?? null;
    if (!$id) {
        header('Location: index.php?page=home');
        exit;
    }

    $trajet = \App\Models\Trajet::getById($id);

    require __DIR__ . '/../Views/trajet/details.php';
}
}
