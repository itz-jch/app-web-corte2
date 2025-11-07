<?php
namespace Infrastructure\Repositories;

use Domain\Entities\OpcionGrado;
use Domain\Repositories\OpcionGradoRepositoryInterface;
use Infrastructure\Database\MySQLConnection;
use PDO;

class MySQLOpcionGradoRepository implements OpcionGradoRepositoryInterface {
    private PDO $db;

    public function __construct() {
        $this->db = MySQLConnection::getInstance();
    }

    public function buscarPorId(string $id): ?OpcionGrado {
        $sql = "SELECT * FROM OPCION_GRADO WHERE id_opcion_grado = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return new OpcionGrado(
            $data['id_opcion_grado'],
            $data['nombre_opcion_grado'],
            $data['estado'],
            $data['descripcion'],
            $data['tipo_modalidad'],
            $data['fecha_creacion']
        );
    }

    public function listarTodos(): array {
        $sql = "SELECT * FROM OPCION_GRADO ORDER BY nombre_opcion_grado ASC";
        $stmt = $this->db->query($sql);

        $opciones = [];
        while ($data = $stmt->fetch()) {
            $opciones[] = new OpcionGrado(
                $data['id_opcion_grado'],
                $data['nombre_opcion_grado'],
                $data['estado'],
                $data['descripcion'],
                $data['tipo_modalidad'],
                $data['fecha_creacion']
            );
        }

        return $opciones;
    }

    public function listarActivos(): array {
        $sql = "SELECT * FROM OPCION_GRADO WHERE estado = 'activo' ORDER BY nombre_opcion_grado ASC";
        $stmt = $this->db->query($sql);

        $opciones = [];
        while ($data = $stmt->fetch()) {
            $opciones[] = new OpcionGrado(
                $data['id_opcion_grado'],
                $data['nombre_opcion_grado'],
                $data['estado'],
                $data['descripcion'],
                $data['tipo_modalidad'],
                $data['fecha_creacion']
            );
        }

        return $opciones;
    }
}

