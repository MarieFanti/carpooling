<?php
namespace App\Models;

use PDO;

class User{
    private static function getConnection(): \PDO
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
 * @return array<string, mixed>|null
 */

    public static function getByEmail(string $email): ?array
{
    $pdo = self::getConnection();

    $stmt = $pdo->prepare("SELECT * FROM employees WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);

    $user = $stmt->fetch(\PDO::FETCH_ASSOC);

    return $user ?: null;
}


     /**
 * @return array<int, array<string, mixed>>
 */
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