<?php
namespace Application\UseCases\TrabajoGrado;

use Domain\Repositories\TrabajoGradoRepositoryInterface;

class ListarTrabajosGrado {
    private TrabajoGradoRepositoryInterface $repository;

    public function __construct(TrabajoGradoRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function ejecutar(?string $idPersona = null): array {
        if ($idPersona) {
            return $this->repository->listarPorPersona($idPersona);
        }
        return $this->repository->listarTodos();
    }
}

