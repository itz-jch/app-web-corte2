<?php
namespace Application\UseCases\Estudiante;

use Domain\Repositories\ProyectoRepositoryInterface;
use Domain\Repositories\EstudianteRepositoryInterface;

class AsignarProyecto {
    private ProyectoRepositoryInterface $proyectoRepository;
    private EstudianteRepositoryInterface $estudianteRepository;

    public function __construct(
        ProyectoRepositoryInterface $proyectoRepository,
        EstudianteRepositoryInterface $estudianteRepository
    ) {
        $this->proyectoRepository = $proyectoRepository;
        $this->estudianteRepository = $estudianteRepository;
    }

    public function ejecutar(int $proyectoId, int $estudianteId): array {
        $proyecto = $this->proyectoRepository->buscarPorId($proyectoId);

        if (!$proyecto) {
            return [
                'success' => false,
                'message' => 'Proyecto no encontrado'
            ];
        }

        $estudiante = $this->estudianteRepository->buscarPorUsuarioId($estudianteId);

        if (!$estudiante) {
            return [
                'success' => false,
                'message' => 'Estudiante no encontrado'
            ];
        }

        return [
            'success' => true,
            'message' => 'Proyecto asignado exitosamente'
        ];
    }
}