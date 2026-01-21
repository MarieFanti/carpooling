<?php
namespace App\Controllers;

use App\Models\User;

/**
 * Contrôleur User : authentification (login/logout) et profil.
 */
class UserController
{
    /** Affiche / traite le formulaire de connexion. */
    public function login(): void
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

    /** Déconnecte l'utilisateur et redirige vers l'accueil. */
    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?page=home');
        exit;
    }

    /** Affiche la page profil (utilisateur connecté). */
    public function profile(): void
    {
        $this->requireLogin();
        $user = $_SESSION['user'];

        // ✅ Correction : afficher la vue profile, pas login
        $view = __DIR__ . '/../Views/user/profile.php';
        require __DIR__ . '/../Views/layout.php';
    }

    /** Vérifie que l'utilisateur est connecté, sinon redirige vers login. */
    private function requireLogin(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }
}