<?php
namespace App\Models;

use PDO;

class Agence
{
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

    public static function getAll()
    {
        $pdo = self::getConnection();
        $stmt = $pdo->query("SELECT * FROM agences ORDER BY nom ASC");
        return $stmt->fetchAll();
    }

    public static function getById(int $id)
    {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM agences WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function create(string $nom)
    {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("INSERT INTO agences (nom) VALUES (:nom)");
        $stmt->execute(['nom' => $nom]);
    }

    public static function update(int $id, string $nom)
    {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("UPDATE agences SET nom = :nom WHERE id = :id");
        $stmt->execute(['nom' => $nom, 'id' => $id]);
    }

    public static function delete(int $id)
    {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("DELETE FROM agences WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}