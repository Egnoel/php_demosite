<?php

namespace Core;

class Authenticator
{
    public function attemp($email, $password): bool
    {
        $user = App::resolve(\Core\Database::class)->query("SELECT * FROM users WHERE email = :email", [
            ':email' => $email
        ])->findOne();

        if($user && password_verify($password, $user['password'])) {
            $this->login($user);
            return true;
        }
        return false;
    }

    public function login($user): void
    {
        $_SESSION['user'] = [
            'email' => $user['email'],
        ];

        session_regenerate_id(true);
    }

    public function logout(): void
    {
        Session::destroy();
    }
}