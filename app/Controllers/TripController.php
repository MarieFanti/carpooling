<?php

namespace App\Controllers;

use App\Models\Trip;
use App\Models\Agency;

class TripController
{
    private function requireLogin(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }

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

            if ($data['departure_datetime'] > $data['arrival_datetime']) {
            $errors[] = "Arrival must be after departure or equal to departure.";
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

        $view = __DIR__ . '/../Views/trip/details.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function edit(): void
    {
        $this->requireLogin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id === 0) {
            header('Location: index.php?page=home');
            exit;
        }

        $trip = Trip::getByIdWithNames($id);

        $isOwner = ($trip && $trip['author_id'] === $_SESSION['user']['id']);
        $isAdmin = ($_SESSION['user']['role'] === 'admin');

        if (!$trip || (!$isOwner && !$isAdmin)) {
            echo "Access denied.";
            exit;
        }

        $errors = [];
        $agencies = Agency::getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'departure_agency_id' => (int)($_POST['departure_agency_id'] ?? 0),
                'arrival_agency_id'   => (int)($_POST['arrival_agency_id'] ?? 0),
                'departure_datetime'  => $_POST['departure_datetime'] ?? '',
                'arrival_datetime'    => $_POST['arrival_datetime'] ?? '',
                'total_seats'         => (int)($_POST['total_seats'] ?? 0),
            ];

            if ($data['departure_agency_id'] === $data['arrival_agency_id']) {
                $errors[] = "Departure and arrival agencies must be different.";
            }

            if ($data['departure_datetime'] > $data['arrival_datetime']) {
            $errors[] = "Arrival must be after departure or equal to departure.";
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

        $view = __DIR__ . '/../Views/trip/edit.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function delete(): void
    {
        $this->requireLogin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id === 0) {
            header('Location: index.php?page=home');
            exit;
        }

        $trip = Trip::getByIdWithNames($id);

        if ($trip && ($trip['author_id'] === $_SESSION['user']['id'] || $_SESSION['user']['role'] === 'admin')) {
            Trip::delete($id);
        }

        header('Location: index.php?page=home');
        exit;
    }

    public static function getAllWithNames(): array
{
    $stmt = self::getDB()->prepare("
        SELECT
            t.id,
            t.departure_datetime,
            t.arrival_datetime,
            t.total_seats,
            t.available_seats,
            t.author_id,

            dep.city AS departure_agency_name,
            arr.city AS arrival_agency_name,

            e.firstname AS contact_first_name,
            e.lastname  AS contact_last_name,
            e.email     AS contact_email,
            e.phone     AS contact_phone

        FROM trips t
        JOIN agencies dep ON dep.id = t.departure_agency_id
        JOIN agencies arr ON arr.id = t.arrival_agency_id
        JOIN employees e  ON e.id = t.contact_person_id

        ORDER BY t.departure_datetime ASC
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
