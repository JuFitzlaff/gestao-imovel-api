<?php

namespace App\Helpers;

class Validator
{
    private array $errors = [];

    public function required(array $data, array $fields): static
    {
        foreach ($fields as $field) {
            if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
                $this->errors[$field] = "O campo '{$field}' é obrigatório.";
            }
        }

        return $this;
    }

    public function email(array $data, string $field): static
    {
        if (isset($data[$field]) && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "O campo '{$field}' deve ser um e-mail válido.";
        }

        return $this;
    }

    public function positiveInt(array $data, string $field): static
    {
        if (isset($data[$field]) && (!is_numeric($data[$field]) || (int) $data[$field] <= 0)) {
            $this->errors[$field] = "O campo '{$field}' deve ser um número inteiro positivo.";
        }

        return $this;
    }

    public function numeric(array $data, string $field): static
    {
        if (isset($data[$field]) && !is_numeric($data[$field])) {
            $this->errors[$field] = "O campo '{$field}' deve ser um valor numérico.";
        }

        return $this;
    }

    public function in(array $data, string $field, array $allowed): static
    {
        if (isset($data[$field]) && !in_array($data[$field], $allowed, true)) {
            $list = implode(', ', $allowed);
            $this->errors[$field] = "O campo '{$field}' deve ser um dos valores: {$list}.";
        }

        return $this;
    }

    public function date(array $data, string $field): static
    {
        if (isset($data[$field]) && $data[$field] !== '') {
            $d = \DateTime::createFromFormat('Y-m-d', $data[$field]);
            if (!$d || $d->format('Y-m-d') !== $data[$field]) {
                $this->errors[$field] = "O campo '{$field}' deve ser uma data válida no formato YYYY-MM-DD.";
            }
        }

        return $this;
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
