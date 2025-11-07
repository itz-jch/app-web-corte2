<?php
namespace Application\UseCases\Estudiante;

use Domain\Entities\Estudiante;
use Domain\Repositories\EstudianteRepositoryInterface;

class CrearEstudiante {
    private EstudianteRepositoryInterface $repository;

    public function __construct(EstudianteRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function ejecutar(
        int $usuarioId,
        string $codigo,
        string $programa,
        ?string $telefono = null
    ): array {
        $estudiante = new Estudiante(
            null,
            $usuarioId,
            $codigo,
            $programa,
            $telefono
        );

        $id = $this->repository->crear($estudiante);

        return [
            'success' => true,
            'id' => $id,
            'message' => 'Estudiante creado exitosamente'
        ];
    }
}