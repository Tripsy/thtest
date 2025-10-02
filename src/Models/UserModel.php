<?php

declare(strict_types=1);

namespace ThinkHuge\Models;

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

    //    /**
    //     * Get all users
    //     */
    //    public function all(): array
    //    {
    //        $stmt = $this->db->query("SELECT * FROM $this->table");
    //        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);
    //
    //        return array_map(fn ($row) => (new self())->fill($row), $rows);
    //    }
}
