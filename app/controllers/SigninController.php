<?php

class SigninController
{
    public function index()
    {
        require_once __DIR__ . '/../views/Sign-in/index.php';
    }

    public function signIn()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($email === 'admin@test.com' && $password === 'admin') {
                $_SESSION['is_login'] = true;

                header('Location: ' . BASEURL . '/dashboard');
                exit;
            } else {
                $error = "Email atau password salah!";
            }
        }
        require_once __DIR__ . '/../views/Sign-in/index.php';
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();

        header('Location: ' . BASEURL . '/sign-in');
    }
}
