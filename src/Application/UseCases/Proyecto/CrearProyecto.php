<?php
namespace Application\UseCases\Proyecto;

use Domain\Entities\Proyecto;
use Domain\Repositories\ProyectoRepositoryInterface;

class CrearProyecto {
    private ProyectoRepositoryInterface $repository;

    public function __construct(ProyectoRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function ejecutar(
        string $titulo,
        string $descripcion,
        int $estudianteId,
        ?int $docenteId = null,
        ?string $fechaInicio = null
    ): array {
        $proyecto = new Proyecto(
            null,
            $titulo,
            $descripcion,
            $estudianteId,
            $docenteId,
            'propuesta',
            $fechaInicio,
            null
        );

        $id = $this->repository->crear($proyecto);

        return ['success' => true, 'id' => $id, 'message' => 'Proyecto creado exitosamente'];
    }
}