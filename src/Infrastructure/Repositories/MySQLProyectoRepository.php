<?php
namespace Infrastructure\Repositories;

use Domain\Entities\Proyecto;
use Domain\Repositories\ProyectoRepositoryInterface;
use Infrastructure\Database\MySQLConnection;
use PDO;

class MySQLProyectoRepository implements ProyectoRepositoryInterface {
    private PDO $db;

    public function __construct() {
        $this->db = MySQLConnection::getInstance();
    }

    public function crear(Proyecto $proyecto): ?int {
        $sql = "INSERT INTO proyectos (titulo, descripcion, estudiante_id, docente_id, estado, fecha_inicio, fecha_fin) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $proyecto->getTitulo(),
            $proyecto->getDescripcion(),
            $proyecto->getEstudianteId(),
            $proyecto->getDocenteId(),
            $proyecto->getEstado(),
            $proyecto->getFechaInicio(),
            $proyecto->getFechaFin()
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function actualizar(Proyecto $proyecto): bool {
        $sql = "UPDATE proyectos SET titulo = ?, descripcion = ?, docente_id = ?, estado = ?, 
                fecha_inicio = ?, fecha_fin = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $proyecto->getTitulo(),
            $proyecto->getDescripcion(),
            $proyecto->getDocenteId(),
            $proyecto->getEstado(),
            $proyecto->getFechaInicio(),
            $proyecto->getFechaFin(),
            $proyecto->getId()
        ]);
    }

    public function buscarPorId(int $id): ?Proyecto {
        $sql = "SELECT * FROM proyectos WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return new Proyecto(
            $data['id'],
            $data['titulo'],
            $data['descripcion'],
            $data['estudiante_id'],
            $data['docente_id'],
            $data['estado'],
            $data['fecha_inicio'],
            $data['fecha_fin']
        );
    }

    public function listarTodos(): array {
        $sql = "SELECT p.*, u.nombre as estudiante_nombre, d.nombre as docente_nombre 
                FROM proyectos p 
                JOIN usuarios u ON p.estudiante_id = u.id 
                LEFT JOIN usuarios d ON p.docente_id = d.id 
                ORDER BY p.created_at DESC";
        $stmt = $this->db->query($sql);

        $proyectos = [];
        while ($data = $stmt->fetch()) {
            $proyectos[] = [
                'proyecto' => new Proyecto(
                    $data['id'],
                    $data['titulo'],
                    $data['descripcion'],
                    $data['estudiante_id'],
                    $data['docente_id'],
                    $data['estado'],
                    $data['fecha_inicio'],
                    $data['fecha_fin']
                ),
                'estudiante_nombre' => $data['estudiante_nombre'],
                'docente_nombre' => $data['docente_nombre']
            ];
        }

        return $proyectos;
    }

    public function listarPorEstudiante(int $estudianteId): array {
        $sql = "SELECT p.*, d.nombre as docente_nombre 
                FROM proyectos p 
                LEFT JOIN usuarios d ON p.docente_id = d.id 
                WHERE p.estudiante_id = ? 
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$estudianteId]);

        $proyectos = [];
        while ($data = $stmt->fetch()) {
            $proyectos[] = [
                'proyecto' => new Proyecto(
                    $data['id'],
                    $data['titulo'],
                    $data['descripcion'],
                    $data['estudiante_id'],
                    $data['docente_id'],
                    $data['estado'],
                    $data['fecha_inicio'],
                    $data['fecha_fin']
                ),
                'docente_nombre' => $data['docente_nombre']
            ];
        }

        return $proyectos;
    }

    public function listarPorDocente(int $docenteId): array {
        $sql = "SELECT p.*, u.nombre as estudiante_nombre 
                FROM proyectos p 
                JOIN usuarios u ON p.estudiante_id = u.id 
                WHERE p.docente_id = ? 
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$docenteId]);

        $proyectos = [];
        while ($data = $stmt->fetch()) {
            $proyectos[] = [
                'proyecto' => new Proyecto(
                    $data['id'],
                    $data['titulo'],
                    $data['descripcion'],
                    $data['estudiante_id'],
                    $data['docente_id'],
                    $data['estado'],
                    $data['fecha_inicio'],
                    $data['fecha_fin']
                ),
                'estudiante_nombre' => $data['estudiante_nombre']
            ];
        }

        return $proyectos;
    }

    public function eliminar(int $id): bool {
        $sql = "DELETE FROM proyectos WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}