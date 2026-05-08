<?php

require_once '../config/Database.php';

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Login con tabla usuario (piñateria_db)
    public function login(string $email, string $password): array|false {
        $stmt = $this->db->prepare('SELECT id_user, nombre_user, apellido_user, email, password FROM usuario WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        $stored = $user['password'] ?? '';

        // Soporta ambos casos:
        // - password hasheada con bcrypt
        // - password en texto plano (tu SQL de ejemplo usa 'Johan')
        if (is_string($stored) && strlen($stored) > 0 && password_verify($password, $stored)) {
            return $user;
        }

        if (hash_equals($stored, $password)) {
            return $user;
        }

        return false;
    }
}

