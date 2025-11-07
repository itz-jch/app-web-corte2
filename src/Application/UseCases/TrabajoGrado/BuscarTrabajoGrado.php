<?php
namespace Application\UseCases\TrabajoGrado;

use Domain\Repositories\TrabajoGradoRepositoryInterface;

class BuscarTrabajoGrado {
    private TrabajoGradoRepositoryInterface $repository;

    public function __construct(TrabajoGradoRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function ejecutar(string $id): ?\Domain\Entities\TrabajoGrado {
        return $this->repository->buscarPorId($id);
    }
}

