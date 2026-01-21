<?php

namespace App\Core;

use PDO;

/**
 * Class Database
 * Gestion centralisée de la connexion PDO
 */
class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=127.0.0.1;dbname=carpooling;charset=utf8mb4';

            self::$pdo = new PDO(
                $dsn,
                'root',
                '',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        }

        return self::$pdo;
    }
}