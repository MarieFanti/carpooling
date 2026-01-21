<?php

namespace App\Models;

use PDO;

class Trip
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


    /**
    * @param array<string, mixed> $data
    */
    public static function create(array $data): bool
    {
        $stmt = self::getDB()->prepare("
            INSERT INTO trips 
            (departure_agency_id, arrival_agency_id, departure_datetime, arrival_datetime, total_seats, available_seats, contact_person_id, author_id)
            VALUES (:departure_agency_id, :arrival_agency_id, :departure_datetime, :arrival_datetime, :total_seats, :available_seats, :contact_person_id, :author_id)
        ");

        return $stmt->execute([
            'departure_agency_id' => $data['departure_agency_id'],
            'arrival_agency_id'   => $data['arrival_agency_id'],
            'departure_datetime'  => $data['departure_datetime'],
            'arrival_datetime'    => $data['arrival_datetime'],
            'total_seats'         => $data['total_seats'],
            'available_seats'     => $data['available_seats'],
            'contact_person_id'   => $data['contact_person_id'],
            'author_id'           => $data['author_id'],
        ]);
    }


    /**
    * @param array<string, mixed> $data
    */
    public static function update(int $id, array $data): bool
{
    $stmt = self::getDB()->prepare("
        UPDATE trips SET
            departure_agency_id = :departure_agency_id,
            arrival_agency_id   = :arrival_agency_id,
            departure_datetime  = :departure_datetime,
            arrival_datetime    = :arrival_datetime,
            total_seats         = :total_seats
        WHERE id = :id
    ");

    return $stmt->execute([
        'departure_agency_id' => $data['departure_agency_id'],
        'arrival_agency_id'   => $data['arrival_agency_id'],
        'departure_datetime'  => $data['departure_datetime'],
        'arrival_datetime'    => $data['arrival_datetime'],
        'total_seats'         => $data['total_seats'],
        'id'                  => $id,
    ]);
}

    public static function delete(int $id): bool
    {
        $stmt = self::getDB()->prepare("DELETE FROM trips WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
 * @return array<string, mixed>|null
 */
    public static function getById(int $id): ?array
    {
        $stmt = self::getDB()->prepare("SELECT * FROM trips WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
 * @return array<string, mixed>|null
 */
   public static function getByIdWithNames(int $id): ?array
{
    $db = self::getDB();

    $sql = "
        SELECT 
            t.*,

            dep.city AS departure_agency_name,
            arr.city AS arrival_agency_name,

            e.firstname AS contact_first_name,
            e.lastname  AS contact_last_name,
            e.email     AS contact_email,
            e.phone     AS contact_phone

        FROM trips t
        JOIN agencies dep ON dep.id = t.departure_agency_id
        JOIN agencies arr ON arr.id = t.arrival_agency_id
        JOIN employees e  ON e.id = t.contact_person_id
        WHERE t.id = :id
        LIMIT 1
    ";

    $stmt = $db->prepare($sql);
    $stmt->execute(['id' => $id]);

    $trip = $stmt->fetch(PDO::FETCH_ASSOC);

    return $trip ?: null;
}

    /**
 * @return array<int, array<string, mixed>>
 */
    public static function getAvailableTrips(): array
    {
        $stmt = self::getDB()->query("
            SELECT t.*, 
                   d.city AS departure_city, 
                   a.city AS arrival_city
            FROM trips t
            JOIN agencies d ON t.departure_agency_id = d.id
            JOIN agencies a ON t.arrival_agency_id = a.id
            WHERE t.available_seats > 0 AND t.departure_datetime >= NOW()
            ORDER BY t.departure_datetime ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
    * @return array<int, array<string, mixed>>
    */
    public static function getAvailableTripsWithNames(): array
    {
    $stmt = self::getDB()->prepare("
        SELECT
            t.id,
            t.departure_datetime,
            t.arrival_datetime,
            t.available_seats,
            t.author_id,

            dep.city AS departure_agency_name,
            arr.city AS arrival_agency_name

        FROM trips t
        JOIN agencies dep ON dep.id = t.departure_agency_id
        JOIN agencies arr ON arr.id = t.arrival_agency_id

        WHERE t.available_seats > 0
          AND t.departure_datetime >= NOW()

        ORDER BY t.departure_datetime ASC
    ");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * @return array<int, array<string, mixed>>
 */
public static function getAllWithNames(): array
{
    $stmt = self::getDB()->prepare("
        SELECT
            t.id,
            t.departure_datetime,
            t.arrival_datetime,
            t.total_seats,
            t.available_seats,
            t.author_id,

            dep.city AS departure_agency_name,
            arr.city AS arrival_agency_name,

            e.firstname AS contact_first_name,
            e.lastname  AS contact_last_name,
            e.email     AS contact_email,
            e.phone     AS contact_phone

        FROM trips t
        JOIN agencies dep ON dep.id = t.departure_agency_id
        JOIN agencies arr ON arr.id = t.arrival_agency_id
        JOIN employees e  ON e.id = t.contact_person_id

        ORDER BY t.departure_datetime ASC
    ");

    $stmt->execute();
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}
}
