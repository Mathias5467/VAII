<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;


class DbAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::findByUsername(trim($username));
        if ($user !== null && $user->isActive() && password_verify($password, $user->getPasswordHash())) {
            session_regenerate_id(true);
            return new UserIdentity($user);
        }
        return null;
    }
}
