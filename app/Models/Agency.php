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
            self::$db = new PDO($dsn, $user, $pass);
            self::$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$db;
    }

    public static function getAll(): array
    {
        $stmt = self::getDB()->query("SELECT id, city AS name FROM agencies ORDER BY city ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById(int $id)
    {
        $stmt = self::getDB()->prepare("SELECT id, city AS name FROM agencies WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
