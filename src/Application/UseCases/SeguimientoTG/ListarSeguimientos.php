<?php
namespace Application\UseCases\SeguimientoTG;

use Domain\Repositories\SeguimientoTGRepositoryInterface;

class ListarSeguimientos {
    private SeguimientoTGRepositoryInterface $repository;

    public function __construct(SeguimientoTGRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function ejecutar(string $idTrabajoGrado): array {
        return $this->repository->listarPorTrabajoGrado($idTrabajoGrado);
    }
}

