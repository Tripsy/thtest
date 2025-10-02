<?php

declare(strict_types=1);

namespace ThinkHuge\Models;

use PDO;
use ThinkHuge\Core\MySql;

abstract class BaseModel
{
    protected PDO $db;

    public ?int $id = null; // All models should have an ID

    protected string $table = '';
    protected array $columns = [];

    public function __construct(string $connectionName = 'mariadb')
    {
        $this->db = MySql::getInstance($connectionName)->getConnection();
    }

    public function toArray($columns = []): array
    {
        $columns = $columns ? array_intersect($columns, $this->columns) : $this->columns;

        $data = [];

        foreach ($columns as $column) {
            $data[$column] = $this->$column ?? null;
        }

        return $data;
    }

    protected function setTable(string $table): void
    {
        $this->table = $table;
    }

    public function getTable(): string
    {
        return $this->table;
    }

    protected function setColumns(array $columns): void
    {
        $this->columns = array_unique(array_merge(['id'], $this->columns, $columns));
    }

    public function withTimestamps(): void
    {
        if (!in_array('created_at', $this->columns)) {
            $this->columns[] = 'created_at';
        }

        if (!in_array('updated_at', $this->columns)) {
            $this->columns[] = 'updated_at';
        }
    }

    public function withSoftDelete(): void
    {
        if (!in_array('deleted_at', $this->columns)) {
            $this->columns[] = 'deleted_at';
        }
    }

    /**
     * Fill model with data (e.g., from database)
     */
    public function fill(object $data, array $columns = []): self
    {
        $columns = $columns ? array_merge($columns, $this->columns) : $this->columns;

        // TODO I could use reflection to transform values to types declared in the model
        foreach ($columns as $column) {
            if (isset($data->$column)) {
                $this->$column = $data->$column;
            }
        }

        return $this;
    }

    public function rawSelectFirst(string $sql, array $binds = [], array $columns = []): ?static
    {
        $stmt = $this->db->prepare($sql. ' LIMIT 1');
        $stmt->execute($binds);

        $data = $stmt->fetch(PDO::FETCH_OBJ);

        return $data ? $this->fill($data, $columns) : null;
    }

    /**
     * Get entry by ID
     */
    public function getById(int $id): ?self
    {
        $stmt = $this->db->prepare("SELECT * FROM $this->table WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);

        $data = $stmt->fetch(PDO::FETCH_OBJ);

        return $data ? $this->fill($data) : null;
    }

    /**
     * Soft delete entry
     *
     * @throws \Exception
     */
    public function softDelete(): bool
    {
        // TODO use transaction
        if (!$this->id) {
            throw new \Exception('Cannot delete entry without ID');
        }

        $stmt = $this->db->prepare(
            "UPDATE $this->table SET deleted_at = NOW() WHERE id = :id"
        );

        return $stmt->execute(['id' => $this->id]);
    }

    /**
     * Delete entry
     *
     * @throws \Exception
     */
    public function delete(): bool
    {
        // TODO use transaction

        if (!$this->id) {
            throw new \Exception('Cannot delete entry without ID');
        }

        $stmt = $this->db->prepare("DELETE FROM $this->table WHERE id = :id");

        return $stmt->execute(['id' => $this->id]);
    }

    /**
     * Update existing entry
     *
     * @throws \Exception
     */
    public function update(array $data): bool
    {
        if (!$this->id) {
            throw new \Exception('Cannot update user without ID');
        }

        $setParts = [];

        foreach ($data as $column => $value) {
            $setParts[] = "`$column` = :$column";
        }

        $setClause = implode(', ', $setParts);

        $stmt = $this->db->prepare(
            "UPDATE $this->table SET $setClause WHERE id = :id"
        );

        return $stmt->execute(array_merge($data, [
            'id' => $this->id,
        ]));
    }
}
