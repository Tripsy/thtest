<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

use PDO;

abstract class Database
{
    protected static array $instances = [];
    protected PDO $connection;

    protected function __construct()
    {
    }

    protected function __clone()
    {
    }

    /**
     * @throws \Exception
     */
    public function __wakeup()
    {
        throw new \Exception('Cannot un-serialize singleton');
    }

    public static function getInstance(string $name = 'mariadb'): static
    {
        if (!isset(static::$instances[$name])) {
            static::$instances[$name] = new static($name);
        }

        return static::$instances[$name];
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }

    public function getConnectionConfig(string $name = 'mariadb'): array
    {
        return [
            'host' => Config::get('DB_HOST', '127.0.0.1'),
            'database' => Config::get('DB_DATABASE', 'test'),
            'username' => Config::get('DB_USERNAME', 'root'),
            'password' => Config::get('DB_PASSWORD', ''),
        ];
    }
}
