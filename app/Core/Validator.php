<?php

namespace App\Core;

class Validator
{
    private array $errors = [];

    public function required(string $field, string $message = ''): self
    {
        if (empty($_POST[$field] ?? '')) {
            $this->errors[$field][] = $message ?: "{$field} est requis";
        }
        return $this;
    }

    public function email(string $field, string $message = ''): self
    {
        if (!empty($_POST[$field]) && !filter_var($_POST[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = $message ?: "{$field} doit être un email valide";
        }
        return $this;
    }

    public function min(string $field, int $min, string $message = ''): self
    {
        if (!empty($_POST[$field]) && strlen($_POST[$field]) < $min) {
            $this->errors[$field][] = $message ?: "{$field} doit avoir au moins {$min} caractères";
        }
        return $this;
    }

    public function max(string $field, int $max, string $message = ''): self
    {
        if (!empty($_POST[$field]) && strlen($_POST[$field]) > $max) {
            $this->errors[$field][] = $message ?: "{$field} ne peut pas dépasser {$max} caractères";
        }
        return $this;
    }

    public function numeric(string $field, string $message = ''): self
    {
        if (!empty($_POST[$field]) && !is_numeric($_POST[$field])) {
            $this->errors[$field][] = $message ?: "{$field} doit être numérique";
        }
        return $this;
    }

    public function isValid(): bool
    {
        return empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getFirstError(string $field): string
    {
        return $this->errors[$field][0] ?? '';
    }
}
