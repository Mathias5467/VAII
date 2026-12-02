<?php

namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_TECHNIK = 'technik';
    public const ROLE_SOFER = 'sofer';

    protected int $id;
    protected string $username;
    protected string $password_hash;
    protected string $name;
    protected string $role;

    public function getId(): int { return $this->id; }

    public function getUsername(): string { return $this->username; }
    public function setUsername(string $username): void { $this->username = $username; }

    public function getPasswordHash(): string { return $this->password_hash; }
    public function setPassword(string $password): void
    {
        $this->password_hash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }

    public function getRole(): string { return $this->role; }
    public function setRole(string $role): void { $this->role = $role; }

    public static function findByUsername(string $username): ?User
    {
        $users = self::getAll('username = ?', [$username]);
        return $users[0] ?? null;
    }
}
