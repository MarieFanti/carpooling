<?php
namespace App\Controllers;

class AdminController
{
    public function dashboard()
    {
        $this->requireAdmin();
        require __DIR__ . '/../Views/admin/dashboard.php';
    }

    public function users()
    {
        $this->requireAdmin();
        require __DIR__ . '/../Views/admin/users.php';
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