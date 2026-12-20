<?php

namespace App\Support;

class Validator
{
    private array $errors = [];

    public function required(string $field, string $value, string $label): static
    {
        return $this->check($field, $value !== '', "$label je povinné pole.");
    }

    public function maxLength(string $field, string $value, int $max, string $label): static
    {
        return $this->check($field, mb_strlen($value) <= $max, "$label môže mať najviac $max znakov.");
    }

    public function matches(string $field, string $value, string $regex, string $message): static
    {
        return $this->check($field, preg_match($regex, $value) === 1, $message);
    }

    public function check(string $field, bool $valid, string $message): static
    {
        if (!$valid && !isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
