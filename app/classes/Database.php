<?php
final class Database
{
    public static function connect(array $config): PDO
    {
        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        // Numeric offsets also work when MySQL's named timezone tables are absent.
        $pdo->prepare('SET SESSION time_zone = ?')->execute([date('P')]);
        return $pdo;
    }
}
