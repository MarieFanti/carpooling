<?php

namespace App\Controllers;

use App\Models\Trip;
use App\Models\Agency;

class TripController
{
    /* =======================
       MÉTHODE DE SÉCURITÉ
       ======================= */
    private function requireLogin(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    /* =======================
       CREATE
       ======================= */
    public function create(): void
    {
        $this->requireLogin();

        $errors = [];
        $agencies = Agency::getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'departure_agency_id' => (int)($_POST['departure_agency_id'] ?? 0),
                'arrival_agency_id'   => (int)($_POST['arrival_agency_id'] ?? 0),
                'departure_datetime'  => $_POST['departure_datetime'] ?? '',
                'arrival_datetime'    => $_POST['arrival_datetime'] ?? '',
                'total_seats'         => (int)($_POST['total_seats'] ?? 0),
                'available_seats'     => (int)($_POST['total_seats'] ?? 0),
                'contact_person_id'   => $_SESSION['user']['id'],
                'author_id'           => $_SESSION['user']['id'],
            ];

            if ($data['departure_agency_id'] === $data['arrival_agency_id']) {
                $errors[] = "Departure and arrival agencies must be different.";
            }

            if ($data['departure_datetime'] >= $data['arrival_datetime']) {
                $errors[] = "Arrival must be after departure.";
            }

            if ($data['total_seats'] <= 0) {
                $errors[] = "Total seats must be greater than 0.";
            }

            if (empty($errors)) {
                Trip::create($data);
                header('Location: index.php?page=home');
                exit;
            }
        }

        $view = __DIR__ . '/../Views/trip/create.php';
        require __DIR__ . '/../Views/layout.php';
    }

    /* =======================
       DETAILS (PUBLIC)
       ======================= */
    public function details(): void
    {
        $id = (int)($_GET['id'] ?? 0);

        if ($id === 0) {
            header('Location: index.php?page=home');
            exit;
        }

        $trip = Trip::getByIdWithNames($id);

        if (!$trip) {
            header('Location: index.php?page=home');
            exit;
        }

        $view = __DIR__ . '/../Views/trip/create.php';
        require __DIR__ . '/../Views/layout.php';
    }

    /* =======================
       EDIT
       ======================= */
    public function edit(): void
    {
        $this->requireLogin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id === 0) {
            header('Location: index.php?page=home');
            exit;
        }

        $trip = Trip::getByIdWithNames($id);

        if (!$trip || $trip['author_id'] !== $_SESSION['user']['id']) {
            echo "Access denied.";
            exit;
        }

        $errors = [];
        $agencies = Agency::getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'departure_agency_id' => (int)$_POST['departure_agency_id'],
                'arrival_agency_id'   => (int)$_POST['arrival_agency_id'],
                'departure_datetime'  => $_POST['departure_datetime'],
                'arrival_datetime'    => $_POST['arrival_datetime'],
                'total_seats'         => (int)$_POST['total_seats'],
                'available_seats'     => (int)$_POST['total_seats'],
            ];

            if ($data['departure_agency_id'] === $data['arrival_agency_id']) {
                $errors[] = "Departure and arrival agencies must be different.";
            }

            if ($data['departure_datetime'] >= $data['arrival_datetime']) {
                $errors[] = "Arrival must be after departure.";
            }

            if ($data['total_seats'] <= 0) {
                $errors[] = "Total seats must be greater than 0.";
            }

            if (empty($errors)) {
                Trip::update($id, $data);
                header('Location: index.php?page=home');
                exit;
            }
        }

        $view = __DIR__ . '/../Views/trip/create.php';
        require __DIR__ . '/../Views/layout.php';
    }

    /* =======================
       DELETE
       ======================= */
    public function delete(): void
    {
        $this->requireLogin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id === 0) {
            header('Location: index.php?page=home');
            exit;
        }

        $trip = Trip::getByIdWithNames($id);

        if ($trip && $trip['author_id'] === $_SESSION['user']['id']) {
            Trip::delete($id);
        }

        header('Location: index.php?page=home');
        exit;
    }
}