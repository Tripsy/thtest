<?php

declare(strict_types=1);

namespace ThinkHuge\Models;

use PDO;
use ThinkHuge\Enums\UserRole;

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

        $this->setTable('user');
        $this->setColumns(['name', 'email', 'password', 'role']);
        $this->withTimestamps();
        $this->withSoftDelete();
    }

    public function toArray($columns = []): array
    {
        $data = parent::toArray($columns);

        if (isset($data['role'])) {
            $data['role'] = UserRole::from($data['role'])->name;
        }

        if (isset($data['password'])) {
            $data['password'] = '******';
        }

        return $data;
    }

    /**
     * Save a new user
     */
    public function save(): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO $this->table (name, email, password, role, created_at) VALUES (:name, :email, :password, :role, NOW())"
        );

        $stmt->execute([
            'name'     => $this->name,
            'email'    => $this->email,
            'password' => password_hash($this->password, PASSWORD_DEFAULT),
            'role'     => $this->role,
        ]);

        $this->id = (int)$this->db->lastInsertId();

        return $this->id;
    }

    public function autoComplete(string $name): array
    {
        $stmt = $this->db->prepare("SELECT id, name FROM $this->table WHERE name LIKE :name");

        $stmt->execute([
            'name' => "$name%"
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
