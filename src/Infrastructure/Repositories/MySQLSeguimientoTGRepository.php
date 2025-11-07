<?php
namespace Infrastructure\Repositories;

use Domain\Entities\SeguimientoTG;
use Domain\Repositories\SeguimientoTGRepositoryInterface;
use Infrastructure\Database\MySQLConnection;
use PDO;

class MySQLSeguimientoTGRepository implements SeguimientoTGRepositoryInterface {
    private PDO $db;

    public function __construct() {
        $this->db = MySQLConnection::getInstance();
    }

    public function crear(SeguimientoTG $seguimiento): string {
        $sql = "INSERT INTO SEGUIMIENTO_TG (id_seguimiento, id_trabajo_grado, id_actor, fecha_registro, 
                id_accion, resumen, id_estado_anterior, id_estado_nuevo, numero_oficio, fecha_oficio, 
                nombre_documento, tipo_documento, archivo, calificacion, distincion, fecha, numero_resolucion) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        
        // Manejar archivo binario
        $archivoBinario = null;
        if ($seguimiento->getArchivo()) {
            $archivoBinario = base64_decode($seguimiento->getArchivo());
        }

        $stmt->execute([
            $seguimiento->getIdSeguimiento(),
            $seguimiento->getIdTrabajoGrado(),
            $seguimiento->getIdActor(),
            $seguimiento->getFechaRegistro(),
            $seguimiento->getIdAccion(),
            $seguimiento->getResumen(),
            $seguimiento->getIdEstadoAnterior(),
            $seguimiento->getIdEstadoNuevo(),
            $seguimiento->getNumeroOficio(),
            $seguimiento->getFechaOficio(),
            $seguimiento->getNombreDocumento(),
            $seguimiento->getTipoDocumento(),
            $archivoBinario,
            $seguimiento->getCalificacion(),
            $seguimiento->getDistincion(),
            $seguimiento->getFecha(),
            $seguimiento->getNumeroResolucion()
        ]);
        return $seguimiento->getIdSeguimiento();
    }

    public function buscarPorId(string $id): ?SeguimientoTG {
        $sql = "SELECT * FROM SEGUIMIENTO_TG WHERE id_seguimiento = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return $this->mapToEntity($data);
    }

    public function listarPorTrabajoGrado(string $idTrabajoGrado): array {
        $sql = "SELECT s.*, 
                a.tipo_accion,
                est_ant.nombre_estado as estado_anterior_nombre,
                est_nuevo.nombre_estado as estado_nuevo_nombre,
                p.nombres, p.apellidos,
                tr.nombre_rol
                FROM SEGUIMIENTO_TG s
                INNER JOIN accion_seg a ON s.id_accion = a.id_accion
                INNER JOIN ACTORES act ON s.id_actor = act.id_actor
                INNER JOIN PERSONA p ON act.id_persona = p.id_persona
                INNER JOIN TIPO_ROL tr ON act.id_tipo_rol = tr.id_rol
                LEFT JOIN ESTADO_TG est_ant ON s.id_estado_anterior = est_ant.id_estado_tg
                LEFT JOIN ESTADO_TG est_nuevo ON s.id_estado_nuevo = est_nuevo.id_estado_tg
                WHERE s.id_trabajo_grado = ?
                ORDER BY s.fecha_registro DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idTrabajoGrado]);

        $seguimientos = [];
        while ($data = $stmt->fetch()) {
            $seguimientos[] = [
                'seguimiento' => $this->mapToEntity($data),
                'accion' => $data['tipo_accion'],
                'estado_anterior' => $data['estado_anterior_nombre'],
                'estado_nuevo' => $data['estado_nuevo_nombre'],
                'persona' => $data['nombres'] . ' ' . $data['apellidos'],
                'rol' => $data['nombre_rol']
            ];
        }

        return $seguimientos;
    }

    public function listarPorActor(string $idActor): array {
        $sql = "SELECT s.*, a.tipo_accion 
                FROM SEGUIMIENTO_TG s
                INNER JOIN accion_seg a ON s.id_accion = a.id_accion
                WHERE s.id_actor = ?
                ORDER BY s.fecha_registro DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idActor]);

        $seguimientos = [];
        while ($data = $stmt->fetch()) {
            $seguimientos[] = $this->mapToEntity($data);
        }

        return $seguimientos;
    }

    public function eliminar(string $id): bool {
        $sql = "DELETE FROM SEGUIMIENTO_TG WHERE id_seguimiento = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    private function mapToEntity(array $data): SeguimientoTG {
        // Convertir archivo binario a base64 si existe
        $archivoBase64 = null;
        if (!empty($data['archivo'])) {
            $archivoBase64 = base64_encode($data['archivo']);
        }

        return new SeguimientoTG(
            $data['id_seguimiento'],
            $data['id_trabajo_grado'],
            $data['id_actor'],
            $data['id_accion'],
            $data['resumen'],
            $data['id_estado_anterior'],
            $data['id_estado_nuevo'],
            $data['fecha_registro'],
            $data['numero_oficio'],
            $data['fecha_oficio'],
            $data['nombre_documento'],
            $data['tipo_documento'],
            $archivoBase64,
            $data['calificacion'] ? (float)$data['calificacion'] : null,
            $data['distincion'],
            $data['fecha'],
            $data['numero_resolucion']
        );
    }
}

