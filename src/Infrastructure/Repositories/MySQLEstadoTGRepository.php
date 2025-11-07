<?php
namespace Infrastructure\Repositories;

use Domain\Entities\EstadoTG;
use Domain\Repositories\EstadoTGRepositoryInterface;
use Infrastructure\Database\MySQLConnection;
use PDO;

class MySQLEstadoTGRepository implements EstadoTGRepositoryInterface {
    private PDO $db;

    public function __construct() {
        $this->db = MySQLConnection::getInstance();
    }

    public function buscarPorId(string $id): ?EstadoTG {
        $sql = "SELECT * FROM ESTADO_TG WHERE id_estado_tg = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return new EstadoTG(
            $data['id_estado_tg'],
            $data['nombre_estado'],
            (int)$data['orden'],
            $data['descripcion']
        );
    }

    public function listarTodos(): array {
        $sql = "SELECT * FROM ESTADO_TG ORDER BY orden ASC";
        $stmt = $this->db->query($sql);

        $estados = [];
        while ($data = $stmt->fetch()) {
            $estados[] = new EstadoTG(
                $data['id_estado_tg'],
                $data['nombre_estado'],
                (int)$data['orden'],
                $data['descripcion']
            );
        }

        return $estados;
    }

    public function listarPorOrden(): array {
        return $this->listarTodos();
    }
}

