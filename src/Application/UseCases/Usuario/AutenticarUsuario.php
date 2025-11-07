<?php
namespace Application\UseCases\Usuario;

use Domain\Repositories\UsuarioRepositoryInterface;

class AutenticarUsuario {
    private UsuarioRepositoryInterface $repository;

    public function __construct(UsuarioRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function ejecutar(string $email, string $password): array {
        $usuario = $this->repository->buscarPorEmail($email);

        if (!$usuario) {
            return ['success' => false, 'message' => 'Credenciales inválidas'];
        }

        if (!$usuario->verificarPassword($password)) {
            return ['success' => false, 'message' => 'Credenciales inválidas'];
        }

        return [
            'success' => true,
            'usuario' => [
                'id' => $usuario->getId(),
                'nombre' => $usuario->getNombre(),
                'email' => $usuario->getEmail(),
                'rol' => $usuario->getRol()
            ]
        ];
    }
}