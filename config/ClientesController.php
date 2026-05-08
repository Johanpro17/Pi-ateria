<?php
require_once __DIR__ . '/../config/Database.php';

class ClientesController {
    private PDO $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->conectar();
    }

    public function listar(): array {
        // En tu BASE_AGENDA.sql el campo `id_usuario` se agrega con ALTER TABLE.
        // Si la DB no se ejecutó con ese ALTER, `id_usuario` podría no existir.
        $sql = "SELECT id_cliente, nombre_cliente, apellido_cliente, telefono, correo, dni, direccion, edad, fecha_reg_cliente FROM cliente ORDER BY id_cliente DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id_cliente): ?array {
        $sql = "SELECT id_cliente, nombre_cliente, apellido_cliente, telefono, correo, dni, direccion, edad, fecha_reg_cliente FROM cliente WHERE id_cliente = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id_cliente]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function registrar(array $data): bool {
        // id_usuario es opcional: solo se inserta si existe la columna.
        $hasIdUsuario = $this->existeColumna('cliente', 'id_usuario');

        if ($hasIdUsuario) {
            $sql = "INSERT INTO cliente (nombre_cliente, apellido_cliente, telefono, correo, dni, direccion, edad, id_usuario)
                    VALUES (:nombre_cliente, :apellido_cliente, :telefono, :correo, :dni, :direccion, :edad, :id_usuario)";
        } else {
            $sql = "INSERT INTO cliente (nombre_cliente, apellido_cliente, telefono, correo, dni, direccion, edad)
                    VALUES (:nombre_cliente, :apellido_cliente, :telefono, :correo, :dni, :direccion, :edad)";
        }

        $stmt = $this->conn->prepare($sql);

        $params = [
            'nombre_cliente' => $data['nombre_cliente'],
            'apellido_cliente' => $data['apellido_cliente'],
            'telefono' => $data['telefono'] ?? null,
            'correo' => $data['correo'],
            'dni' => $data['dni'],
            'direccion' => $data['direccion'] ?? null,
            'edad' => $data['edad'] ?? null,
        ];

        if ($hasIdUsuario) {
            $params['id_usuario'] = $data['id_usuario'] ?? null;
        }

        return $stmt->execute($params);
    }

    public function actualizar(int $id_cliente, array $data): bool {
        $hasIdUsuario = $this->existeColumna('cliente', 'id_usuario');

        if ($hasIdUsuario) {
            $sql = "UPDATE cliente SET
                        nombre_cliente = :nombre_cliente,
                        apellido_cliente = :apellido_cliente,
                        telefono = :telefono,
                        correo = :correo,
                        dni = :dni,
                        direccion = :direccion,
                        edad = :edad,
                        id_usuario = :id_usuario
                    WHERE id_cliente = :id_cliente";
        } else {
            $sql = "UPDATE cliente SET
                        nombre_cliente = :nombre_cliente,
                        apellido_cliente = :apellido_cliente,
                        telefono = :telefono,
                        correo = :correo,
                        dni = :dni,
                        direccion = :direccion,
                        edad = :edad
                    WHERE id_cliente = :id_cliente";
        }

        $stmt = $this->conn->prepare($sql);

        $params = [
            'nombre_cliente' => $data['nombre_cliente'],
            'apellido_cliente' => $data['apellido_cliente'],
            'telefono' => $data['telefono'] ?? null,
            'correo' => $data['correo'],
            'dni' => $data['dni'],
            'direccion' => $data['direccion'] ?? null,
            'edad' => $data['edad'] ?? null,
            'id_cliente' => $id_cliente,
        ];

        if ($hasIdUsuario) {
            $params['id_usuario'] = $data['id_usuario'] ?? null;
        }

        return $stmt->execute($params);
    }

    private function existeColumna(string $tabla, string $columna): bool {
        $sql = "SHOW COLUMNS FROM {$tabla} LIKE :col";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['col' => $columna]);
        return (bool)$stmt->fetch();
    }

    public function eliminar(int $id_cliente): bool {
        $sql = "DELETE FROM cliente WHERE id_cliente = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id_cliente]);
    }
}
?>

