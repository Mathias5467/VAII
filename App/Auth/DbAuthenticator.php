<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\AppUser;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\App;
use Framework\Core\IIdentity;

class DbAuthenticator extends SessionAuthenticator
{
    public function __construct(App $app)
    {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']),
        ]);
        ini_set('session.use_strict_mode', '1');

        parent::__construct($app);
    }

    public function getUser(): AppUser
    {
        $user = parent::getUser();

        if ($user->isLoggedIn()) {
            $current = User::getOne($user->getId());
            if ($current === null || !$current->isActive() || $current->getRole() !== $user->getRole()) {
                $this->logout();
                return new AppUser();
            }
        }

        return $user;
    }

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
