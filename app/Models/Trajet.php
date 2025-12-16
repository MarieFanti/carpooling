<?php
namespace App\Models;

use PDO;

class Trajet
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

    public static function getAvailableTrajets()
    {
        $pdo = self::getConnection();
        $stmt = $pdo->query("SELECT * FROM trajets WHERE places_disponibles > 0 ORDER BY date_depart ASC");
        return $stmt->fetchAll();
    }

    
    /**
     * Crée un nouveau trajet
     */

    public static function create(array $data)
    {
         $pdo = self::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO trajets 
            (agence_depart, agence_arrivee, date_depart, date_arrivee, places_total, places_disponibles, contact_nom, contact_email, contact_tel)
            VALUES
            (:depart, :arrivee, :date_depart, :date_arrivee, :places_total, :places_disponibles, :nom, :email, :tel)
        ");

        $stmt->execute([
            'depart' => $data['agence_depart'],
            'arrivee' => $data['agence_arrivee'],
            'date_depart' => $data['date_depart'],
            'date_arrivee' => $data['date_arrivee'],
            'places_total' => $data['places_total'],
            'places_disponibles' => $data['places_disponibles'],
            'nom' => $data['contact_nom'],
            'email' => $data['contact_email'],
            'tel' => $data['contact_tel']
        ]);
    }

    
    // Méthode pour récupérer un trajet par son ID
    public static function getById(int $id)
    {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM trajets WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Modifier un trajet
    public static function update(int $id, array $data)
    {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("
            UPDATE trajets SET
            agence_depart = :depart,
            agence_arrivee = :arrivee,
            date_depart = :date_depart,
            date_arrivee = :date_arrivee,
            places_total = :places_total,
            places_disponibles = :places_disponibles,
            contact_tel = :tel
            WHERE id = :id
        ");
        $stmt->execute([
            'depart' => $data['agence_depart'],
            'arrivee' => $data['agence_arrivee'],
            'date_depart' => $data['date_depart'],
            'date_arrivee' => $data['date_arrivee'],
            'places_total' => $data['places_total'],
            'places_disponibles' => $data['places_disponibles'],
            'tel' => $data['contact_tel'],
            'id' => $id
        ]);
    }

    // Supprimer un trajet
    public static function delete(int $id)
    {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare("DELETE FROM trajets WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public static function getAll()
{
    $pdo = self::getConnection();
    $stmt = $pdo->query("SELECT * FROM trajets ORDER BY date_depart ASC");
    return $stmt->fetchAll();
}
}
