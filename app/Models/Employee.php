<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Employee {
    public static function all() {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM employees");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM employees WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
