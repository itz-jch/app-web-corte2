<?php
namespace Application\UseCases\Proyecto;

use Domain\Entities\Proyecto;
use Domain\Repositories\ProyectoRepositoryInterface;

class ActualizarProyecto {
    private ProyectoRepositoryInterface $repository;

    public function __construct(ProyectoRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function ejecutar(
        int $id,
        string $titulo,
        string $descripcion,
        int $estudianteId,
        ?int $docenteId,
        string $estado,
        ?string $fechaInicio,
        ?string $fechaFin
    ): array {
        $proyecto = new Proyecto(
            $id,
            $titulo,
            $descripcion,
            $estudianteId,
            $docenteId,
            $estado,
            $fechaInicio,
            $fechaFin
        );

        $resultado = $this->repository->actualizar($proyecto);

        if ($resultado) {
            return ['success' => true, 'message' => 'Proyecto actualizado exitosamente'];
        } else {
            return ['success' => false, 'message' => 'Error al actualizar el proyecto'];
        }
    }
}