<?php
namespace Application\UseCases\Proyecto;

use Domain\Repositories\ProyectoRepositoryInterface;

class ListarProyectos {
    private ProyectoRepositoryInterface $repository;

    public function __construct(ProyectoRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function ejecutar(?int $usuarioId = null, ?string $rol = null): array {
        if ($rol === 'estudiante' && $usuarioId) {
            return $this->repository->listarPorEstudiante($usuarioId);
        } elseif ($rol === 'docente' && $usuarioId) {
            return $this->repository->listarPorDocente($usuarioId);
        } else {
            return $this->repository->listarTodos();
        }
    }
}