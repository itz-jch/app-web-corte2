<?php
namespace Infrastructure\Repositories;

use Domain\Entities\Actores;
use Domain\Repositories\ActoresRepositoryInterface;
use Infrastructure\Database\MySQLConnection;
use PDO;

class MySQLActoresRepository implements ActoresRepositoryInterface {
    private PDO $db;

    public function __construct() {
        $this->db = MySQLConnection::getInstance();
    }

    public function crear(Actores $actor): string {
        $sql = "INSERT INTO ACTORES (id_actor, id_persona, id_trabajo_grado, id_tipo_rol, fecha_asignacion, 
                fecha_retiro, estado, observaciones) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $actor->getIdActor(),
            $actor->getIdPersona(),
            $actor->getIdTrabajoGrado(),
            $actor->getIdTipoRol(),
            $actor->getFechaAsignacion(),
            $actor->getFechaRetiro(),
            $actor->getEstado(),
            $actor->getObservaciones()
        ]);
        return $actor->getIdActor();
    }

    public function actualizar(Actores $actor): bool {
        $sql = "UPDATE ACTORES SET id_tipo_rol = ?, fecha_retiro = ?, estado = ?, observaciones = ?
                WHERE id_actor = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $actor->getIdTipoRol(),
            $actor->getFechaRetiro(),
            $actor->getEstado(),
            $actor->getObservaciones(),
            $actor->getIdActor()
        ]);
    }

    public function buscarPorId(string $id): ?Actores {
        $sql = "SELECT * FROM ACTORES WHERE id_actor = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return $this->mapToEntity($data);
    }

    public function buscarPorTrabajoGrado(string $idTrabajoGrado): array {
        $sql = "SELECT a.*, p.nombres, p.apellidos, p.correo_electronico, tr.nombre_rol
                FROM ACTORES a
                INNER JOIN PERSONA p ON a.id_persona = p.id_persona
                INNER JOIN TIPO_ROL tr ON a.id_tipo_rol = tr.id_rol
                WHERE a.id_trabajo_grado = ?
                ORDER BY a.fecha_asignacion DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idTrabajoGrado]);

        $actores = [];
        while ($data = $stmt->fetch()) {
            $actores[] = [
                'actor' => $this->mapToEntity($data),
                'persona' => [
                    'nombres' => $data['nombres'],
                    'apellidos' => $data['apellidos'],
                    'correo' => $data['correo_electronico']
                ],
                'rol' => $data['nombre_rol']
            ];
        }

        return $actores;
    }

    public function buscarPorPersonaYTrabajo(string $idPersona, string $idTrabajoGrado): ?Actores {
        $sql = "SELECT * FROM ACTORES WHERE id_persona = ? AND id_trabajo_grado = ? AND estado = 'activo'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idPersona, $idTrabajoGrado]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return $this->mapToEntity($data);
    }

    public function buscarPorPersona(string $idPersona): array {
        $sql = "SELECT * FROM ACTORES WHERE id_persona = ? AND estado = 'activo'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idPersona]);

        $actores = [];
        while ($data = $stmt->fetch()) {
            $actores[] = $this->mapToEntity($data);
        }

        return $actores;
    }

    public function eliminar(string $id): bool {
        $sql = "DELETE FROM ACTORES WHERE id_actor = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    private function mapToEntity(array $data): Actores {
        return new Actores(
            $data['id_actor'],
            $data['id_persona'],
            $data['id_trabajo_grado'],
            $data['id_tipo_rol'],
            $data['estado'],
            $data['fecha_asignacion'],
            $data['fecha_retiro'],
            $data['observaciones']
        );
    }
}

