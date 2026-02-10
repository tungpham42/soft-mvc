<?php
namespace Core;

use PDO;
use PDOException;

abstract class Model {
    protected static $db = null;

    public function __construct() {
        if (self::$db === null) {
            try {
                $host = $_ENV['DB_HOST'];
                $db   = $_ENV['DB_NAME'];
                $user = $_ENV['DB_USER'];
                $pass = $_ENV['DB_PASS'];

                $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

                self::$db = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => $_ENV['APP_DEBUG'] === 'true' 
                        ? PDO::ERRMODE_EXCEPTION 
                        : PDO::ERRMODE_SILENT,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
            } catch (PDOException $e) {
                // If debug is off, show a generic message
                if ($_ENV['APP_DEBUG'] === 'true') {
                    die("Connection failed: " . $e->getMessage());
                } else {
                    die("A database error occurred.");
                }
            }
        }
    }
}