<?php
namespace Infrastructure\Repositories;

use Domain\Entities\TrabajoGrado;
use Domain\Repositories\TrabajoGradoRepositoryInterface;
use Infrastructure\Database\MySQLConnection;
use PDO;

class MySQLTrabajoGradoRepository implements TrabajoGradoRepositoryInterface {
    private PDO $db;

    public function __construct() {
        $this->db = MySQLConnection::getInstance();
    }

    public function crear(TrabajoGrado $trabajoGrado): string {
        $sql = "INSERT INTO TRABAJO_GRADO (id_trabajo_grado, titulo_trabajo, fecha_fin_estima, fecha_inicio, 
                resumen, id_opcion_grado, id_estado_actual, fecha_registro, id_empresa_practica, 
                id_programa_academico) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $trabajoGrado->getIdTrabajoGrado(),
            $trabajoGrado->getTituloTrabajo(),
            $trabajoGrado->getFechaFinEstima(),
            $trabajoGrado->getFechaInicio(),
            $trabajoGrado->getResumen(),
            $trabajoGrado->getIdOpcionGrado(),
            $trabajoGrado->getIdEstadoActual(),
            $trabajoGrado->getFechaRegistro(),
            $trabajoGrado->getIdEmpresaPractica(),
            $trabajoGrado->getIdProgramaAcademico()
        ]);
        return $trabajoGrado->getIdTrabajoGrado();
    }

    public function actualizar(TrabajoGrado $trabajoGrado): bool {
        $sql = "UPDATE TRABAJO_GRADO SET titulo_trabajo = ?, fecha_fin_estima = ?, fecha_inicio = ?, 
                resumen = ?, id_opcion_grado = ?, id_estado_actual = ?, id_empresa_practica = ?, 
                id_programa_academico = ? 
                WHERE id_trabajo_grado = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $trabajoGrado->getTituloTrabajo(),
            $trabajoGrado->getFechaFinEstima(),
            $trabajoGrado->getFechaInicio(),
            $trabajoGrado->getResumen(),
            $trabajoGrado->getIdOpcionGrado(),
            $trabajoGrado->getIdEstadoActual(),
            $trabajoGrado->getIdEmpresaPractica(),
            $trabajoGrado->getIdProgramaAcademico(),
            $trabajoGrado->getIdTrabajoGrado()
        ]);
    }

    public function buscarPorId(string $id): ?TrabajoGrado {
        $sql = "SELECT * FROM TRABAJO_GRADO WHERE id_trabajo_grado = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return $this->mapToEntity($data);
    }

    public function listarTodos(): array {
        $sql = "SELECT tg.*, 
                og.nombre_opcion_grado, 
                est.nombre_estado,
                pa.nombre_programa
                FROM TRABAJO_GRADO tg
                LEFT JOIN OPCION_GRADO og ON tg.id_opcion_grado = og.id_opcion_grado
                LEFT JOIN ESTADO_TG est ON tg.id_estado_actual = est.id_estado_tg
                LEFT JOIN PROGRAMA_ACADEMICO pa ON tg.id_programa_academico = pa.id_programa
                ORDER BY tg.fecha_registro DESC";
        $stmt = $this->db->query($sql);

        $trabajos = [];
        while ($data = $stmt->fetch()) {
            $trabajos[] = [
                'trabajo' => $this->mapToEntity($data),
                'opcion_grado' => $data['nombre_opcion_grado'],
                'estado' => $data['nombre_estado'],
                'programa' => $data['nombre_programa']
            ];
        }

        return $trabajos;
    }

    public function listarPorPersona(string $idPersona): array {
        $sql = "SELECT tg.*, 
                og.nombre_opcion_grado, 
                est.nombre_estado,
                pa.nombre_programa,
                a.id_tipo_rol,
                tr.nombre_rol
                FROM TRABAJO_GRADO tg
                INNER JOIN ACTORES a ON tg.id_trabajo_grado = a.id_trabajo_grado
                LEFT JOIN OPCION_GRADO og ON tg.id_opcion_grado = og.id_opcion_grado
                LEFT JOIN ESTADO_TG est ON tg.id_estado_actual = est.id_estado_tg
                LEFT JOIN PROGRAMA_ACADEMICO pa ON tg.id_programa_academico = pa.id_programa
                LEFT JOIN TIPO_ROL tr ON a.id_tipo_rol = tr.id_rol
                WHERE a.id_persona = ? AND a.estado = 'activo'
                ORDER BY tg.fecha_registro DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idPersona]);

        $trabajos = [];
        while ($data = $stmt->fetch()) {
            $trabajos[] = [
                'trabajo' => $this->mapToEntity($data),
                'opcion_grado' => $data['nombre_opcion_grado'],
                'estado' => $data['nombre_estado'],
                'programa' => $data['nombre_programa'],
                'rol' => $data['nombre_rol']
            ];
        }

        return $trabajos;
    }

    public function eliminar(string $id): bool {
        $sql = "DELETE FROM TRABAJO_GRADO WHERE id_trabajo_grado = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    private function mapToEntity(array $data): TrabajoGrado {
        return new TrabajoGrado(
            $data['id_trabajo_grado'],
            $data['titulo_trabajo'],
            $data['fecha_inicio'],
            $data['id_opcion_grado'],
            $data['id_estado_actual'],
            $data['id_programa_academico'],
            $data['resumen'],
            $data['fecha_fin_estima'],
            $data['id_empresa_practica'],
            $data['fecha_registro']
        );
    }
}

