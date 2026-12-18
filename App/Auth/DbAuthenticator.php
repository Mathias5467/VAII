<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Auth\AppUser;
use Framework\Core\IIdentity;
use Framework\Core\App;


class DbAuthenticator extends SessionAuthenticator
{
    private ?AppUser $checked = null;

    public function getUser(): AppUser
    {
        if ($this->checked !== null) {
            return $this->checked;
        }

        $user = parent::getUser();
        if ($user->isLoggedIn()) {
            $current = User::getOne($user->getId());
            if ($current === null || !$current->isActive() || $current->getRole() !== $user->getRole()) {
                $this->logout();
                $user = new AppUser();
            }
        }

        return $this->checked = $user;
    }

    public function logout(): void
    {
        $this->checked = null;
        parent::logout();
    }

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
