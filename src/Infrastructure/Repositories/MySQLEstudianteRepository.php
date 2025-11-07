<?php
namespace Infrastructure\Repositories;

use Domain\Entities\Estudiante;
use Domain\Repositories\EstudianteRepositoryInterface;
use Infrastructure\Database\MySQLConnection;
use PDO;

class MySQLEstudianteRepository implements EstudianteRepositoryInterface {
    private PDO $db;

    public function __construct() {
        $this->db = MySQLConnection::getInstance();
    }

    public function crear(Estudiante $estudiante): ?int {
        $sql = "INSERT INTO estudiantes (usuario_id, codigo, programa, telefono) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $estudiante->getUsuarioId(),
            $estudiante->getCodigo(),
            $estudiante->getPrograma(),
            $estudiante->getTelefono()
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function buscarPorUsuarioId(int $usuarioId): ?Estudiante {
        $sql = "SELECT * FROM estudiantes WHERE usuario_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usuarioId]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return new Estudiante(
            $data['id'],
            $data['usuario_id'],
            $data['codigo'],
            $data['programa'],
            $data['telefono']
        );
    }

    public function listarTodos(): array {
        $sql = "SELECT e.*, u.nombre, u.email 
                FROM estudiantes e 
                JOIN usuarios u ON e.usuario_id = u.id";
        $stmt = $this->db->query($sql);

        $estudiantes = [];
        while ($data = $stmt->fetch()) {
            $estudiantes[] = [
                'estudiante' => new Estudiante(
                    $data['id'],
                    $data['usuario_id'],
                    $data['codigo'],
                    $data['programa'],
                    $data['telefono']
                ),
                'nombre' => $data['nombre'],
                'email' => $data['email']
            ];
        }

        return $estudiantes;
    }
}