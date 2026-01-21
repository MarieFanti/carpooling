<?php
namespace App\Controllers;

use App\Models\Agency;
use App\Models\Trip;
use App\Models\User;

class AdminController
{
    public function dashboard(): void
    {
        $this->requireAdmin();
        $view = __DIR__ . '/../Views/admin/dashboard.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function users(): void
    {
        $this->requireAdmin();
        // Si tu as déjà un modèle User avec getAll(), garde-le. Sinon adapte.
        $users = User::getAll(); // doit renvoyer la liste employees
        $view = __DIR__ . '/../Views/admin/users.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function agencies(): void
    {
        $this->requireAdmin();
        $agencies = Agency::getAll();
        $view = __DIR__ . '/../Views/admin/agencies.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function agencyCreate(): void
    {
        $this->requireAdmin();

        $errors = [];
        $city = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $city = trim($_POST['city'] ?? '');

            if ($city === '') {
                $errors[] = "La ville est obligatoire.";
            }

            if (empty($errors)) {
                Agency::create(['city' => $city]);
                header('Location: index.php?page=admin-agencies');
                exit;
            }
        }

        $mode = 'create';
        $view = __DIR__ . '/../Views/admin/agency_form.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function agencyEdit(): void
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?page=admin-agencies');
            exit;
        }

        $agency = Agency::getById($id);
        if (!$agency) {
            header('Location: index.php?page=admin-agencies');
            exit;
        }

        $errors = [];
        $city = $agency['city'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $city = trim($_POST['city'] ?? '');

            if ($city === '') {
                $errors[] = "La ville est obligatoire.";
            }

            if (empty($errors)) {
                Agency::update($id, ['city' => $city]);
                header('Location: index.php?page=admin-agencies');
                exit;
            }
        }

        $mode = 'edit';
        $view = __DIR__ . '/../Views/admin/agency_form.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function agencyDelete(): void
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            // Optionnel : empêcher suppression si agence utilisée par un trajet (FK).
            Agency::delete($id);
        }

        header('Location: index.php?page=admin-agencies');
        exit;
    }

    public function trips(): void
    {
        $this->requireAdmin();

        $trips = Trip::getAllWithNames(); // on l’ajoute dans Trip model
        $view = __DIR__ . '/../Views/admin/trips.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function tripDelete(): void
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            Trip::delete($id);
        }

        header('Location: index.php?page=admin-trips');
        exit;
    }

   private function requireAdmin(): void
{
    if (!isset($_SESSION['user'])) {
        header('Location: index.php?page=login');
        exit;
    }

    $role = strtolower(trim((string)($_SESSION['user']['role'] ?? '')));

    if ($role !== 'admin') {
        header('Location: index.php?page=login');
        exit;
    }
}
}
