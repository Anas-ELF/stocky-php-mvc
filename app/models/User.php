<?php
// app/models/User.php

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // ------------------------------------------------------------------
    // AUTHENTIFICATION
    // ------------------------------------------------------------------

    /**
     * Vérifie les identifiants et retourne l'utilisateur ou false
     */
    public function authenticate(string $email, string $password): array|false {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    // ------------------------------------------------------------------
    // CRUD
    // ------------------------------------------------------------------

    public function getAll(): array {
        return $this->db->query('SELECT id, name, email, role, created_at FROM users ORDER BY name')
                        ->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(string $name, string $email, string $password, string $role): bool {
        // Vérifier unicité email
        $check = $this->db->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) return false;

        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)'
        );
        return $stmt->execute([
            $name,
            $email,
            password_hash($password, PASSWORD_BCRYPT),
            $role
        ]);
    }

    public function update(int $id, string $name, string $email, string $role): bool|string {
        // Verifier unicite email en excluant l'utilisateur courant
        $check = $this->db->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $check->execute([$email, $id]);
        if ($check->fetch()) return 'email_taken';

        $stmt = $this->db->prepare(
            'UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?'
        );
        return $stmt->execute([$name, $email, $role, $id]) ? true : false;
    }

    public function updatePassword(int $id, string $newPassword): bool {
        $stmt = $this->db->prepare('UPDATE users SET password = ? WHERE id = ?');
        return $stmt->execute([password_hash($newPassword, PASSWORD_BCRYPT), $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = ?');
        return $stmt->execute([$id]);
    }

    // ------------------------------------------------------------------
    // SESSION HELPERS (statiques)
    // ------------------------------------------------------------------

    public static function isLoggedIn(): bool {
        return isset($_SESSION['user']);
    }

    public static function currentUser(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public static function hasRole(string ...$roles): bool {
        $user = self::currentUser();
        return $user && in_array($user['role'], $roles);
    }

    /**
     * Redirige si non connecté ou mauvais rôle
     */
    public static function requireRole(string ...$roles): void {
        if (!self::isLoggedIn()) {
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }
        if (!self::hasRole(...$roles)) {
            header('Location: ' . BASE_URL . '/index.php?page=unauthorized');
            exit;
        }
    }
}
