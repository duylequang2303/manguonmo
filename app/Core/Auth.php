<?php

namespace App\Core;

class Auth
{
    public static function check(): bool
    {
        return Session::has('user');
    }

    public static function user(): ?array
    {
        return Session::get('user');
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user['id'] ?? null;
    }

    public static function role(): ?string
    {
        $user = self::user();
        return $user['role'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function isCustomer(): bool
    {
        return self::role() === 'customer';
    }

    public static function login(array $user): void
    {
        unset($user['password']);
        Session::set('user', $user);
    }

    public static function logout(): void
    {
        Session::remove('user');
    }
}
