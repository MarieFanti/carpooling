<?php

namespace App\Models;

use PDO;

class Agency
{
    private static ?PDO $db = null;

    private static function getDB(): PDO
    {
        if (self::$db === null) {
            $host = '127.0.0.1';
            $dbname = 'carpooling';
            $user = 'root';
            $pass = '';
            $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";
            self::$db = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
        }
        return self::$db;
    }
// ...

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function getAll(): array
    {
        $stmt = self::getDB()->query("SELECT id, city FROM agencies ORDER BY city ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * @return array<string, mixed>|null
     */
    public static function getById(int $id): ?array
    {
        $stmt = self::getDB()->prepare("SELECT id, city FROM agencies WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function create(array $data): bool
    {
        $stmt = self::getDB()->prepare("INSERT INTO agencies (city) VALUES (:city)");
        return $stmt->execute(['city' => $data['city']]);
    }


     /**
     * @param array<string, mixed> $data
     */
    public static function update(int $id, array $data): bool
    {
        $stmt = self::getDB()->prepare("UPDATE agencies SET city = :city WHERE id = :id");
        return $stmt->execute(['city' => $data['city'], 'id' => $id]);
    }


    
    public static function delete(int $id): bool
    {
        $stmt = self::getDB()->prepare("DELETE FROM agencies WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
