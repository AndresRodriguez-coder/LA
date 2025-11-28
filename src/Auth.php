<?php

class Auth {
    private static $currentUser = null;

    public static function login($email, $password) {
        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            self::$currentUser = $user;
            return true;
        }
        return false;
    }

    public static function logout() {
        self::$currentUser = null;
    }

    public static function user() {
        return self::$currentUser;
    }

    public static function check() {
        return self::$currentUser !== null;
    }
    
    public static function id() {
        return self::$currentUser ? self::$currentUser['id'] : null;
    }
}
