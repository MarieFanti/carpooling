<?php
namespace App\Controllers;

use App\Models\User;

class UserController
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = User::getByEmail($email);

            if ($user && password_verify($password, $user['password'])) {

                $_SESSION['user'] = [
                    'id'        => $user['id'],
                    'firstname' => $user['firstname'],
                    'lastname'  => $user['lastname'],
                    'email'     => $user['email'],
                    'role'      => $user['role']
                ];

                header('Location: index.php?page=home');
                exit;
            }

            $error = "Email ou mot de passe incorrect";
        }

        $view = __DIR__ . '/../Views/user/login.php';
        require __DIR__ . '/../Views/layout.php';
    }

    public function logout()
    {
        session_destroy();
        header('Location: index.php?page=home');
        exit;
    }

    public function profile()
    {
        $this->requireLogin();
        $user = $_SESSION['user'];

        $view = __DIR__ . '/../Views/user/login.php';
        require __DIR__ . '/../Views/layout.php';
    }

    private function requireLogin()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }
}
