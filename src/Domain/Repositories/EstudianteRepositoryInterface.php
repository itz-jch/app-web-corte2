<?php
namespace Domain\Repositories;

use Domain\Entities\Estudiante;

interface EstudianteRepositoryInterface {
    public function crear(Estudiante $estudiante): ?int;
    public function buscarPorUsuarioId(int $usuarioId): ?Estudiante;
    public function listarTodos(): array;
}