<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/Auth.php';

class AuthController
{
    public function get($action)
    {
        if ($action === 'login') {
            if (Auth::check()) {
                redirect('index.php?page=dashboard&action=index');
            }
            $pageTitle = 'Login';
            require __DIR__ . '/../views/auth/login.php';
        } elseif ($action === 'logout') {
            redirect('index.php?page=auth&action=login');
        } else {
            redirect('index.php?page=auth&action=login');
        }
    }

    public function post($action)
    {
        if ($action === 'login') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
                flash('error', 'Invalid CSRF token');
                redirect('index.php?page=auth&action=login');
            }
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';
            $u = (new UserModel())->findByEmail($email);
            if (!$u) {
                flash('error', 'Invalid credentials');
                redirect('index.php?page=auth&action=login');
            }
            if ((int) ($u['is_active'] ?? 0) !== 1) {
                flash('error', 'Account suspended. Contact admin.');
                redirect('index.php?page=auth&action=login');
            }
            if (!password_verify($password, $u['password'])) {
                flash('error', 'Invalid credentials');
                redirect('index.php?page=auth&action=login');
            }
            Auth::login($u);
            redirect('index.php?page=dashboard&action=index');
        }

        if ($action === 'logout') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
                flash('error', 'Invalid CSRF token');
                redirect('index.php?page=dashboard&action=index');
            }
            Auth::logout();
        }
    }
}
