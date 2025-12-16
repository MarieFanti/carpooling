<?php
namespace App\Core;

use PDO;
use PDOException;

class Database {
    private static $instance = null;

    public static function getInstance() {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    'mysql:host=localhost;dbname=carpooling;charset=utf8mb4',
                    'root', // ton user MySQL
                    '',     // ton mot de passe
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
            } catch (PDOException $e) {
                die("Erreur DB : " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}