<?php
namespace Infrastructure\Repositories;

use Domain\Entities\AccionSeg;
use Domain\Repositories\AccionSegRepositoryInterface;
use Infrastructure\Database\MySQLConnection;
use PDO;

class MySQLAccionSegRepository implements AccionSegRepositoryInterface {
    private PDO $db;

    public function __construct() {
        $this->db = MySQLConnection::getInstance();
    }

    public function buscarPorId(string $id): ?AccionSeg {
        $sql = "SELECT * FROM accion_seg WHERE id_accion = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return new AccionSeg(
            $data['id_accion'],
            $data['tipo_accion'],
            $data['descripcion']
        );
    }

    public function listarTodos(): array {
        $sql = "SELECT * FROM accion_seg ORDER BY tipo_accion ASC";
        $stmt = $this->db->query($sql);

        $acciones = [];
        while ($data = $stmt->fetch()) {
            $acciones[] = new AccionSeg(
                $data['id_accion'],
                $data['tipo_accion'],
                $data['descripcion']
            );
        }

        return $acciones;
    }
}

