<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Agence;
use App\Models\Trajet;

class AdminController
{
    /**
     * Tableau de bord principal
     */
    public function dashboard()
    {
        session_start();
        $this->checkAdmin();

        require __DIR__ . '/../Views/admin/dashboard.php';
    }

    /**
     * Lister tous les utilisateurs
     */
    public function users()
    {
        session_start();
        $this->checkAdmin();

        $users = User::getAll();
        require __DIR__ . '/../Views/admin/users.php';
    }

    /**
     * Lister toutes les agences
     */
    public function agencies()
    {
        session_start();
        $this->checkAdmin();

        $agences = Agence::getAll();
        require __DIR__ . '/../Views/admin/agencies.php';
    }

    /**
     * Créer ou modifier une agence
     */
    public function saveAgence()
    {
        session_start();
        $this->checkAdmin();

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $nom = $_POST['nom'] ?? '';

            if (empty($nom)) {
                $errors[] = "Le nom de l'agence est requis.";
            }

            if (empty($errors)) {
                if ($id) {
                    Agence::update($id, $nom);
                } else {
                    Agence::create($nom);
                }

                header('Location: index.php?page=admin_agencies');
                exit;
            }
        }

        $agence = isset($id) ? Agence::getById($id) : null;

        require __DIR__ . '/../Views/admin/save_agency.php';
    }

    /**
     * Supprimer une agence
     */
    public function deleteAgence()
    {
        session_start();
        $this->checkAdmin();

        $id = $_GET['id'] ?? null;
        if ($id) {
            Agence::delete($id);
        }
        header('Location: index.php?page=admin_agencies');
        exit;
    }

    /**
     * Lister tous les trajets
     */
    public function trajets()
    {
        session_start();
        $this->checkAdmin();

        $trajets = Trajet::getAll();
        require __DIR__ . '/../Views/admin/trajets.php';
    }

    /**
     * Supprimer un trajet
     */
    public function deleteTrajet()
    {
        session_start();
        $this->checkAdmin();

        $id = $_GET['id'] ?? null;
        if ($id) {
            Trajet::delete($id);
        }

        header('Location: index.php?page=admin_trajets');
        exit;
    }

    /**
     * Vérifie si l'utilisateur est admin
     */
    private function checkAdmin()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php?page=login');
            exit;
        }
    }
}