<?php
require_once __DIR__ . '/../config/Database.php';

class Usuario {
    private PDO $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->conectar();
    }

    public function login(string $nombre, string $clave): ?array {
        $sql = "SELECT * FROM usuario WHERE nombre = :nombre LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['nombre' => $nombre]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            return null;
        }

        // Si la clave en BD está hasheada con password_hash:
        if (isset($usuario['clave']) && password_verify($clave, $usuario['clave'])) {
            return $usuario;
        }

        // Fallback por si guardaste la clave en texto plano (evita romper tu BD actual)
        if (isset($usuario['clave']) && $clave === $usuario['clave']) {
            return $usuario;
        }

        return null;
    }
}
?>
