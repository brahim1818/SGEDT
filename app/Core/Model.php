<?php

namespace App\Core;

abstract class Model
{
    protected Database $db;
    protected string $table = '';

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
        return $this->db->fetchAll($sql);
    }

    public function getById(int $id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }

    public function create(array $data): int
    {
        return $this->db->insert($this->table, $data);
    }

    public function update(int $id, array $data): int
    {
        return $this->db->update($this->table, $data, 'id = ?', [$id]);
    }

    public function delete(int $id): int
    {
        return $this->db->delete($this->table, 'id = ?', [$id]);
    }

    public function count(): int
    {
        $sql    = "SELECT COUNT(*) as count FROM {$this->table}";
        $result = $this->db->fetch($sql);
        return $result['count'] ?? 0;
    }

    public function search(string $field, string $value): array
    {
        // ✔ COLLATE explicite pour éviter le conflit unicode_ci vs general_ci
        $sql = "SELECT * FROM {$this->table}
                WHERE {$field} COLLATE utf8mb4_unicode_ci LIKE ?
                ORDER BY id DESC";
        return $this->db->fetchAll($sql, ["%{$value}%"]);
    }
}