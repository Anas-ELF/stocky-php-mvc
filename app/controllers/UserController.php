<?php
// app/controllers/UserController.php

class UserController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function index(): void {
        User::requireRole('admin');
        $users = $this->userModel->getAll();
        require APP_PATH . '/views/admin/users.php';
    }

    public function create(): void {
        User::requireRole('admin');
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name     = trim($_POST['name']     ?? '');
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');
            $role     = trim($_POST['role']     ?? 'vendor');

            // Whitelist des rôles autorisés
            $allowedRoles = ['admin', 'vendor', 'supplier', 'client'];
            if (!in_array($role, $allowedRoles, true)) {
                $role = 'vendor'; // Valeur par défaut sécurisée
            }

            if (!$name || !$email || !$password) {
                $error = 'Tous les champs sont obligatoires.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email invalide.';
            } else {
                $ok = $this->userModel->create($name, $email, $password, $role);
                if ($ok) {
                    header('Location: ' . BASE_URL . '/index.php?page=users&success=1');
                    exit;
                }
                $error = 'Cet email est déjà utilisé.';
            }
        }
        require APP_PATH . '/views/admin/user_form.php';
    }

    public function edit(): void {
        User::requireRole('admin');
        $id   = (int)($_GET['id'] ?? 0);
        $user = $this->userModel->getById($id);
        $error = '';

        if (!$user) {
            header('Location: ' . BASE_URL . '/index.php?page=users');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = trim($_POST['name']  ?? '');
            $email = trim($_POST['email'] ?? '');
            $role  = trim($_POST['role']  ?? 'vendor');

            // Whitelist des rôles autorisés
            $allowedRoles = ['admin', 'vendor', 'supplier', 'client'];
            if (!in_array($role, $allowedRoles, true)) {
                $role = 'vendor';
            }

            if (!$name || !$email) {
                $error = 'Nom et email sont obligatoires.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Adresse email invalide.';
            } else {
                $result = $this->userModel->update($id, $name, $email, $role);

                if ($result === 'email_taken') {
                    $error = 'Cet email est déjà utilisé par un autre compte.';
                } else {
                    // Changer le mot de passe seulement si le champ est rempli
                    $newPassword = trim($_POST['password'] ?? '');
                    if ($newPassword !== '') {
                        $this->userModel->updatePassword($id, $newPassword);
                    }
                    header('Location: ' . BASE_URL . '/index.php?page=users&success=1');
                    exit;
                }
            }
        }
        require APP_PATH . '/views/admin/user_form.php';
    }

    public function delete(): void {
        User::requireRole('admin');

        $id = (int)($_GET['id'] ?? 0);
        // Interdire de se supprimer soi-même
        if ($id === (int)User::currentUser()['id']) {
            header('Location: ' . BASE_URL . '/index.php?page=users&error=self');
            exit;
        }
        $this->userModel->delete($id);
        header('Location: ' . BASE_URL . '/index.php?page=users&deleted=1');
        exit;
    }
}
