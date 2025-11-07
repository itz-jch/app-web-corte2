<?php
namespace Domain\Repositories;

use Domain\Entities\Usuario;

interface UsuarioRepositoryInterface {
    public function crear(Usuario $usuario): ?int;
    public function buscarPorEmail(string $email): ?Usuario;
    public function buscarPorId(int $id): ?Usuario;
    public function listarPorRol(string $rol): array;
}