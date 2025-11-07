<?php
namespace Application\UseCases\Usuario;

use Domain\Entities\Usuario;
use Domain\Repositories\UsuarioRepositoryInterface;

class CrearUsuario {
    private UsuarioRepositoryInterface $repository;

    public function __construct(UsuarioRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function ejecutar(string $nombre, string $email, string $password, string $rol = 'estudiante'): array {
        if ($this->repository->buscarPorEmail($email)) {
            return ['success' => false, 'message' => 'El email ya está registrado'];
        }

        $usuario = new Usuario(null, $nombre, $email, '', $rol);
        $usuario->setPassword($password);

        $id = $this->repository->crear($usuario);

        return ['success' => true, 'id' => $id, 'message' => 'Usuario creado exitosamente'];
    }
}