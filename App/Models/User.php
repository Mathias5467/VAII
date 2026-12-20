<?php

namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    public const ROLES = [
        self::ROLE_ADMIN => 'Správca skladu',
        self::ROLE_TECHNIK => 'Technik',
        self::ROLE_SOFER => 'Šofér',
    ];

    public const ROLE_ADMIN = 'admin';
    public const ROLE_TECHNIK = 'technik';
    public const ROLE_SOFER = 'sofer';

    protected int $id;
    protected string $username;
    protected string $password_hash;
    protected string $name;
    protected string $role;
    protected string $email;
    protected int $is_active = 1;
    protected ?string $created_at = null;

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }
    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getPasswordHash(): string
    {
        return $this->password_hash;
    }
    public function setPassword(string $password): void
    {
        $this->password_hash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function getName(): string
    {
        return $this->name;
    }
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getRole(): string
    {
        return $this->role;
    }
    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public static function findByUsername(string $username): ?User
    {
        $users = self::getAll('username = ?', [$username]);
        return $users[0] ?? null;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function isActive(): bool
    {
        return $this->is_active === 1;
    }
    public function setActive(bool $active): void
    {
        $this->is_active = $active ? 1 : 0;
    }

    public function setCreatedAt(string $created_at): void
    {
        $this->created_at = $created_at;
    }
}
