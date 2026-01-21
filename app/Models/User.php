<?php
namespace App\Models;

use PDO;

class User{
    private static function getConnection()
    {
         $host = '127.0.0.1';
        $db   = 'carpooling';
        $user = 'root';
        $pass = '';
        $charset = 'utf8mb4';

         $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        return new PDO($dsn, $user, $pass, $options);
    }

     /**
     * Récupère un utilisateur à partir de son email
     */

     public static function getByEmail(string $email)
     {
         $pdo = self::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM employees WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
     }

      public static function getAll(): array
{
    $pdo = self::getConnection();

    $stmt = $pdo->query("
        SELECT 
            id,
            firstname,
            lastname,
            email,
            role
        FROM employees
        ORDER BY lastname ASC
    ");

    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}
}