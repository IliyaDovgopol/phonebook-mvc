<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller {
    public function loginForm(){ return $this->view('auth/login'); }
    public function registerForm(){ return $this->view('auth/register'); }

    public function login() {
        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = User::findByLogin($login) ?: User::findByEmail($login);
        if (!$login || !password_verify($password, $user['password_hash'])) {
            return $this->view('auth/login', ['error' => 'Login or password are invalid']);
        }
        $_SESSION['user_id'] = $user['id'];
        if (headers_sent($file, $line)) {
            throw new \RuntimeException("Headers already sent at $file:$line");
        }
        header('Location: /contacts');
        exit;
    }

    public function register() {
        $login = trim($_POST['login'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validate inputs
        if(!preg_match('~^[a-zA-Z0-9]{1,16}$~',$login)) return $this->view('auth/register',['error'=>'Login: Latin+numbers, up to 16']);
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) return $this->view('auth/register',['error'=>'Invalid email']);
        if(!(strlen($password)>=6 && preg_match('~[a-z]~',$password) && preg_match('~[A-Z]~',$password) && preg_match('~\d~',$password))) {
            return $this->view('auth/register',['error'=>'Password ≥6, mixed case and numbers']);
        }

        try {
        $userId = User::create([
            'login'         => $login,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                return $this->view('auth/register', ['error' => 'Login or email required']);
            }
            return $this->view('auth/register', ['error' => 'DB error: '.$e->getCode()]);
        }

        if ($userId <= 0) {
            return $this->view('auth/register', ['error' => 'Failed to create user']);
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        session_write_close(); 
        header('Location: /contacts', true, 303);
        exit;
    }

    public function logout(){
        session_destroy();
        header('Location: /'); 
        exit;
    }
}