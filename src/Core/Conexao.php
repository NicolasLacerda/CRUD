<?php

namespace App\Core;

class Conexao
{

    private static $hostname = "localhost";
    private static $dbname = "crud";
    private static $username = "root";
    private static $password = "";
    private static $pdo = null;

    public static function conexao()
    {

        try {
            if (self::$pdo == null) {
                self::$pdo = new \PDO(
                    "mysql:host=" . self::$hostname . ";dbname=" . self::$dbname . ";charset=utf8mb4",
                    self::$username,
                    self::$password,
                    [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
                );
            }

            return self::$pdo;
        } catch (\PDOException $e) {
            echo "" . $e->getMessage();
        }
    }
}