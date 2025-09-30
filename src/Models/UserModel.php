<?php

declare(strict_types=1);

namespace ThinkHuge\Models;

use PDO;

final class UserModel extends BaseModel
{
    // Model properties
    public ?string $name = null;
    public ?string $email = null;
    public ?string $password = null;
    public ?string $role = null;

    protected ?string $created_at = null;
    protected ?string $updated_at = null;
    protected ?string $deleted_at = null;

    public function __construct()
    {
        parent::__construct();

        $this->setTable('users');
        $this->setColumns(['name', 'email', 'password']);
        $this->withTimestamps();
        $this->withSoftDelete();
    }

    /**
     * @description Save a new user
     */
    public function save(): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (name, email, password, created_at) VALUES (:name, :email, :password, NOW())"
        );

        $stmt->execute([
            'name'     => $this->name,
            'email'    => $this->email,
            'password' => password_hash($this->password, PASSWORD_DEFAULT),
        ]);

        $this->id = (int)$this->db->lastInsertId();

        return $this->id;
    }

    /**
     * @description Update existing user
     *
     * @throws \Exception
     */
    public function update(): bool
    {
        if (!$this->id) {
            throw new \Exception('Cannot update user without ID');
        }

        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET name = :name, email = :email, updated_at = NOW() WHERE id = :id"
        );

        return $stmt->execute([
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
        ]);
    }


    /**
     * Get all users
     */
    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        return array_map(fn ($row) => (new self())->fill($row), $rows);
    }
}
