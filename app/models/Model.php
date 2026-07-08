<?php
require_once __DIR__ . '/../../config/database.php';

/**
 * Clase base: implementa las operaciones CRUD genéricas.
 * Cada modelo hijo solo define $table (y $primaryKey si es distinto de "id").
 */
class Model
{
    protected PDO $pdo;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function all(string $orderBy = 'id DESC'): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy}";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function find($id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $columnas = implode(', ', array_keys($data));
        $marcas   = implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->pdo->prepare("INSERT INTO {$this->table} ($columnas) VALUES ($marcas)");
        return $stmt->execute(array_values($data));
    }

    public function update($id, array $data): bool
    {
        $set = implode(', ', array_map(fn($c) => "$c = ?", array_keys($data)));
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET $set WHERE {$this->primaryKey} = ?");
        return $stmt->execute([...array_values($data), $id]);
    }

    public function delete($id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?");
        return $stmt->execute([$id]);
    }
}
