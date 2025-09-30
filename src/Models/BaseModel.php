<?php

declare(strict_types=1);

namespace ThinkHuge\Models;

use ThinkHuge\Core\MySql;
use PDO;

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

    protected function setTable(string $table): void
    {
        $this->table = $table;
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
    public function fill(object $data): self
    {
        foreach ($this->columns as $column) {
            if (isset($data->$column)) {
                $this->$column = $data->$column;
            }
        }
        return $this;
    }

    /**
     * @description Get entry by ID
     */
    public function getById(int $id): ?self
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_OBJ);

        return $data ? $this->fill($data) : null;
    }

    /**
     * @description Soft delete entry
     *
     * @throws \Exception
     */
    public function softDelete(): bool
    {
        if (!$this->id) {
            throw new \Exception('Cannot delete entry without ID');
        }

        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET deleted_at = NOW() WHERE id = :id"
        );

        return $stmt->execute(['id' => $this->id]);
    }

    /**
     * @description Delete entry
     *
     * @throws \Exception
     */
    public function delete(): bool
    {
        if (!$this->id) {
            throw new \Exception('Cannot delete entry without ID');
        }

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");

        return $stmt->execute(['id' => $this->id]);
    }
}
