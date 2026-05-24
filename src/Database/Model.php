<?php

namespace App\Database;

use App\Config\Database;

abstract class Model
{
    protected \PDO $pdo;

    protected string $table;

    protected array $fillable = [];

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table} ORDER BY id ASC");

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();

        return $result !== false ? $result : null;
    }

    public function create(array $data): ?array
    {
        $filtered = $this->filterFillable($data);

        if (empty($filtered)) {
            return null;
        }

        $columns      = implode(', ', array_keys($filtered));
        $placeholders = implode(', ', array_map(fn($k) => ":{$k}", array_keys($filtered)));

        $sql  = "INSERT INTO {$this->table} ({$columns}, created_at, updated_at) VALUES ({$placeholders}, NOW(), NOW()) RETURNING *";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->prefixKeys($filtered));

        return $stmt->fetch() ?: null;
    }

    public function update(int $id, array $data): ?array
    {
        $filtered = $this->filterFillable($data);

        if (empty($filtered)) {
            return null;
        }

        $setParts = array_map(fn($k) => "{$k} = :{$k}", array_keys($filtered));
        $setClause = implode(', ', $setParts);

        $sql  = "UPDATE {$this->table} SET {$setClause}, updated_at = NOW() WHERE id = :id RETURNING *";
        $stmt = $this->pdo->prepare($sql);

        $params        = $this->prefixKeys($filtered);
        $params[':id'] = $id;

        $stmt->execute($params);

        return $stmt->fetch() ?: null;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    protected function filterFillable(array $data): array
    {
        return array_filter(
            $data,
            fn($key) => in_array($key, $this->fillable, true),
            ARRAY_FILTER_USE_KEY
        );
    }

    protected function prefixKeys(array $data): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            $result[":{$key}"] = $value;
        }

        return $result;
    }
}
