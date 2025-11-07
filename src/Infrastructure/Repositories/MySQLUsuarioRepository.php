<?php
namespace Infrastructure\Repositories;

use Domain\Entities\Usuario;
use Domain\Repositories\UsuarioRepositoryInterface;
use Infrastructure\Database\MySQLConnection;
use PDO;

class MySQLUsuarioRepository implements UsuarioRepositoryInterface {
    private PDO $db;

    public function __construct() {
        $this->db = MySQLConnection::getInstance();
    }

    public function crear(Usuario $usuario): ?int {
        $sql = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $usuario->getNombre(),
            $usuario->getEmail(),
            $usuario->getPassword(),
            $usuario->getRol()
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function buscarPorEmail(string $email): ?Usuario {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return new Usuario(
            $data['id'],
            $data['nombre'],
            $data['email'],
            $data['password'],
            $data['rol']
        );
    }

    public function buscarPorId(int $id): ?Usuario {
        $sql = "SELECT * FROM usuarios WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return new Usuario(
            $data['id'],
            $data['nombre'],
            $data['email'],
            $data['password'],
            $data['rol']
        );
    }

    public function listarPorRol(string $rol): array {
        $sql = "SELECT * FROM usuarios WHERE rol = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$rol]);

        $usuarios = [];
        while ($data = $stmt->fetch()) {
            $usuarios[] = new Usuario(
                $data['id'],
                $data['nombre'],
                $data['email'],
                $data['password'],
                $data['rol']
            );
        }

        return $usuarios;
    }
}