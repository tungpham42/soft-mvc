<?php
namespace App\Models;

use Core\Model;

class User extends Model {
    public function getAllUsers() {
        $stmt = self::$db->query("SELECT id, name, email FROM users");
        return $stmt->fetchAll();
    }
}