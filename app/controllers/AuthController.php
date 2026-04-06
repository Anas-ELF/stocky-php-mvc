<?php
// app/controllers/AuthController.php

class AuthController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login(): void {
        // Déjà connecté → rediriger
        if (User::isLoggedIn()) {
            $this->redirectByRole();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');

            $user = $this->userModel->authenticate($email, $password);
            if ($user) {
                // Stocker en session (sans le mot de passe)
                session_regenerate_id(true); // Protection contre la fixation de session
                unset($user['password']);
                $_SESSION['user'] = $user;
                $this->redirectByRole();
            } else {
                $error = 'Email ou mot de passe incorrect.';
            }
        }
        require APP_PATH . '/views/shared/login.php';
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }

    private function redirectByRole(): void {
        $role = $_SESSION['user']['role'];
        $dest = match($role) {
            'admin'    => 'dashboard',
            'vendor'   => 'pos',
            'supplier' => 'supplier_stock',
            'client'   => 'shop',
            default    => 'login',
        };
        header('Location: ' . BASE_URL . '/index.php?page=' . $dest);
        exit;
    }

    public function register(): void {
        if (User::isLoggedIn()) { $this->redirectByRole(); }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name     = trim($_POST['name']     ?? '');
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');
            $confirm  = trim($_POST['confirm']  ?? '');
            if (!$name || !$email || !$password) {
                $error = 'Tous les champs sont obligatoires.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email invalide.';
            } elseif (strlen($password) < 6) {
                $error = 'Le mot de passe doit contenir au moins 6 caractères.';
            } elseif ($password !== $confirm) {
                $error = 'Les mots de passe ne correspondent pas.';
            } else {
                $ok = $this->userModel->create($name, $email, $password, 'client');
                if ($ok) {
                    $user = $this->userModel->authenticate($email, $password);
                    session_regenerate_id(true); // Protection contre la fixation de session
                    unset($user['password']);
                    $_SESSION['user'] = $user;
                    header('Location: ' . BASE_URL . '/index.php?page=shop');
                    exit;
                }
                $error = 'Cet email est déjà utilisé.';
            }
        }
        require APP_PATH . '/views/shared/register.php';
    }
}
