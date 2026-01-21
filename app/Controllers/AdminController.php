<?php
namespace App\Controllers;

class AdminController
{
    public function dashboard()
    {
        $this->requireAdmin();
        $view = __DIR__ . '/../Views/admin/dashboard.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function users()
    {
        $this->requireAdmin();
        $view = __DIR__ . '/../Views/admin/users.php';
        require __DIR__ . '/../Views/layout.php';
    }

    private function requireAdmin()
    {
        if (
            !isset($_SESSION['user']) ||
            $_SESSION['user']['role'] !== 'admin'
        ) {
            header('Location: index.php?page=login');
            exit;
        }
    }
}