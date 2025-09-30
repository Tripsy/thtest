<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

class Validator
{
    private array $data;
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public static function make(array $data): self
    {
        return new self($data);
    }

    public function required(string $field, string $message = null): self
    {
        if (!isset($this->data[$field]) || trim((string)$this->data[$field]) === '') {
            $this->errors[$field][] = $message ?? "{$field} is required";
        }

        return $this;
    }

    public function email(string $field, string $message = null): self
    {
        if (isset($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = $message ?? "{$field} must be a valid email address";
        }

        return $this;
    }

    public function min(string $field, int $length, string $message = null): self
    {
        if (isset($this->data[$field]) && strlen((string)$this->data[$field]) < $length) {
            $this->errors[$field][] = $message ?? "{$field} must be at least {$length} characters";
        }

        return $this;
    }

    public function max(string $field, int $length, string $message = null): self
    {
        if (isset($this->data[$field]) && strlen((string)$this->data[$field]) > $length) {
            $this->errors[$field][] = $message ?? "{$field} must not exceed {$length} characters";
        }

        return $this;
    }

    public function numeric(string $field, string $message = null): self
    {
        if (isset($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field][] = $message ?? "{$field} must be a number";
        }

        return $this;
    }

    public function password(string $field, int $minLength = 8, string $message = null): self
    {
        if (!isset($this->data[$field]) || trim((string)$this->data[$field]) === '') {
            $this->errors[$field][] = $message ?? "{$field} is required";
            return $this;
        }

        $value = (string)$this->data[$field];

        // Check length
        if (strlen($value) < $minLength) {
            $this->errors[$field][] = $message ?? "{$field} must be at least {$minLength} characters";
        }

        // Check at least one uppercase letter
        if (!preg_match('/[A-Z]/', $value)) {
            $this->errors[$field][] = $message ?? "{$field} must contain at least one uppercase letter";
        }

        // Check at least one special character
        if (!preg_match('/[\W_]/', $value)) { // \W = non-word char, _ included
            $this->errors[$field][] = $message ?? "{$field} must contain at least one special character";
        }

        return $this;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }
}
