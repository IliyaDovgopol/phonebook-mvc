<?php

namespace App\Models;

use App\Core\DB;

class User {
    public static function findByLogin(string $login) {
        $stmt = DB::pdo()->prepare("SELECT * FROM users WHERE login = :login LIMIT 1");
        $stmt->execute(['login' => $login]);
        return $stmt->fetch();
    }
    public static function findByEmail(string $email) {
        $stmt = DB::pdo()->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
    public static function create(array $data): int {
        $stmt = DB::pdo()->prepare(
            "INSERT INTO users (login, email, password_hash, created_at)
            VALUES (:login, :email, :password_hash, NOW())"
        );
        $stmt->execute([
            'login' => $data['login'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
        ]);
        return (int) DB::pdo()->lastInsertId();
    }
}