<?php

namespace App\Auth;

use App\Models\User;
use Framework\Core\IIdentity;


class UserIdentity implements IIdentity
{
    private int $id;
    private string $username;
    private string $name;
    private string $role;

    public function __construct(User $user)
    {
        $this->id = $user->getId();
        $this->username = $user->getUsername();
        $this->name = $user->getName();
        $this->role = $user->getRole();
    }

    public function getId(): int { return $this->id; }
    public function getUsername(): string { return $this->username; }
    public function getName(): string { return $this->name; }
    public function getRole(): string { return $this->role; }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function getRoleLabel(): string
    {
        return match ($this->role) {
            User::ROLE_ADMIN => 'Správca skladu',
            User::ROLE_TECHNIK => 'Technik',
            User::ROLE_SOFER => 'Šofér',
            default => $this->role,
        };
    }
}
