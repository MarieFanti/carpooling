<?php
namespace App\Controllers;

use App\Models\User;

class UserController
{
    /**
     * Affiche le formulaire de connexion et traite la soumission
     */
    public function login()
    {
        session_start();

        // Si le formulaire est soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            // Vérifier l'utilisateur en base
            $user = User::getByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                // Stocker les infos utilisateur dans la session
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'prenom' => $user['prenom'],
                    'nom' => $user['nom'],
                    'email' => $user['email'],
                    'role' => $user['role'] // 'user' ou 'admin'
                ];

                // Redirection vers la page d'accueil
                header('Location: index.php?page=home');
                exit;
            } else {
                $error = "Identifiant ou mot de passe incorrect.";
            }
        }

        // Afficher la vue du formulaire
        require __DIR__ . '/../Views/user/login.php';
    }

    /**
     * Déconnexion de l'utilisateur
     */
    public function logout()
    {
        session_start();
        session_destroy();
        header('Location: index.php?page=home');
        exit;
    }

    /**
     * Affiche le profil de l'utilisateur connecté
     */
    public function profile()
    {
        session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $user = $_SESSION['user'];
        require __DIR__ . '/../Views/user/profile.php';
    }
}
