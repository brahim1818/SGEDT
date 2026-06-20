<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private string $host     = 'localhost';
    private string $db       = 'emploi_temps';
    private string $user     = 'root';
    private string $password = '';
    private PDO $pdo;

    public function __construct()
    {
        $this->connect();
    }

    public function connect(): PDO
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4";
            $this->pdo = new PDO(
                $dsn,
                $this->user,
                $this->password,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_PERSISTENT         => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                ]
            );

            // Double protection : exécution directe après connexion
            $this->pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
            $this->pdo->exec("SET collation_connection = utf8mb4_unicode_ci");
            $this->pdo->exec("SET character_set_client = utf8mb4");
            $this->pdo->exec("SET character_set_results = utf8mb4");

            return $this->pdo;
        } catch (PDOException $e) {
            die('Erreur de connexion: ' . $e->getMessage());
        }
    }

    public function getPDO(): PDO
    {
        return $this->pdo ?? $this->connect();
    }

    public function query(string $sql, array $params = [])
    {
        try {
            $stmt = $this->getPDO()->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            die('Erreur SQL: ' . $e->getMessage());
        }
    }

    public function fetch(string $sql, array $params = [])
    {
        return $this->query($sql, $params)->fetch();
    }

    public function fetchAll(string $sql, array $params = [])
    {
        return $this->query($sql, $params)->fetchAll();
    }

    public function insert(string $table, array $data): int
    {
        $columns      = implode(',', array_keys($data));
        $placeholders = implode(',', array_fill(0, count($data), '?'));
        $sql          = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $this->query($sql, array_values($data));
        return (int) $this->getPDO()->lastInsertId();
    }

    public function update(string $table, array $data, string $where, array $params = []): int
    {
        $set       = implode(',', array_map(fn($k) => "{$k}=?", array_keys($data)));
        $sql       = "UPDATE {$table} SET {$set} WHERE {$where}";
        $allParams = array_merge(array_values($data), $params);
        return $this->query($sql, $allParams)->rowCount();
    }

    public function delete(string $table, string $where, array $params = []): int
    {
        return $this->query("DELETE FROM {$table} WHERE {$where}", $params)->rowCount();
    }
}