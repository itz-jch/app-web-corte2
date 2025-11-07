<?php
namespace Infrastructure\Repositories;

use Domain\Entities\ProgramaAcademico;
use Domain\Repositories\ProgramaAcademicoRepositoryInterface;
use Infrastructure\Database\MySQLConnection;
use PDO;

class MySQLProgramaAcademicoRepository implements ProgramaAcademicoRepositoryInterface {
    private PDO $db;

    public function __construct() {
        $this->db = MySQLConnection::getInstance();
    }

    public function buscarPorId(string $id): ?ProgramaAcademico {
        $sql = "SELECT * FROM PROGRAMA_ACADEMICO WHERE id_programa = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return new ProgramaAcademico(
            $data['id_programa'],
            $data['nombre_programa'],
            $data['id_nivel_formacion'],
            $data['id_facultad'],
            $data['estado']
        );
    }

    public function listarTodos(): array {
        $sql = "SELECT * FROM PROGRAMA_ACADEMICO ORDER BY nombre_programa ASC";
        $stmt = $this->db->query($sql);

        $programas = [];
        while ($data = $stmt->fetch()) {
            $programas[] = new ProgramaAcademico(
                $data['id_programa'],
                $data['nombre_programa'],
                $data['id_nivel_formacion'],
                $data['id_facultad'],
                $data['estado']
            );
        }

        return $programas;
    }

    public function listarActivos(): array {
        $sql = "SELECT * FROM PROGRAMA_ACADEMICO WHERE estado = 'activo' ORDER BY nombre_programa ASC";
        $stmt = $this->db->query($sql);

        $programas = [];
        while ($data = $stmt->fetch()) {
            $programas[] = new ProgramaAcademico(
                $data['id_programa'],
                $data['nombre_programa'],
                $data['id_nivel_formacion'],
                $data['id_facultad'],
                $data['estado']
            );
        }

        return $programas;
    }
}

