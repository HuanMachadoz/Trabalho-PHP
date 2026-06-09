<?php

class Database {

    private static ?PDO $pdo = null;

    public static function conn(): PDO {
        if (self::$pdo === null) {

            $cfg = require __DIR__ . '/../../config/database.php';

            $dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']};charset={$cfg['charset']}";

            $opts = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], $opts);
            } catch (PDOException $e) {

                die('Erro de conexão com o banco: ' . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
