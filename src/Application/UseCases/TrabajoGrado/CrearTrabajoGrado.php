<?php
namespace Application\UseCases\TrabajoGrado;

use Domain\Entities\TrabajoGrado;
use Domain\Entities\Actores;
use Domain\Repositories\TrabajoGradoRepositoryInterface;
use Domain\Repositories\ActoresRepositoryInterface;
use Infrastructure\Helpers\IdGenerator;

class CrearTrabajoGrado {
    private TrabajoGradoRepositoryInterface $trabajoRepository;
    private ActoresRepositoryInterface $actoresRepository;

    public function __construct(
        TrabajoGradoRepositoryInterface $trabajoRepository,
        ActoresRepositoryInterface $actoresRepository
    ) {
        $this->trabajoRepository = $trabajoRepository;
        $this->actoresRepository = $actoresRepository;
    }

    public function ejecutar(
        string $tituloTrabajo,
        string $fechaInicio,
        string $idOpcionGrado,
        string $idProgramaAcademico,
        string $idPersonaEstudiante,
        ?string $resumen = null,
        ?string $fechaFinEstima = null,
        ?string $idEmpresaPractica = null,
        ?string $idPersonaDirector = null
    ): array {
        try {
            // Generar ID único para el trabajo de grado
            $idTrabajoGrado = IdGenerator::generate('TG');
            $estadoInicial = 'EST001'; // Propuesta

            // Crear trabajo de grado
            $trabajoGrado = new TrabajoGrado(
                $idTrabajoGrado,
                $tituloTrabajo,
                $fechaInicio,
                $idOpcionGrado,
                $estadoInicial,
                $idProgramaAcademico,
                $resumen,
                $fechaFinEstima,
                $idEmpresaPractica
            );

            $this->trabajoRepository->crear($trabajoGrado);

            // Crear actor estudiante
            $idActorEstudiante = IdGenerator::generate('ACT');
            $actorEstudiante = new Actores(
                $idActorEstudiante,
                $idPersonaEstudiante,
                $idTrabajoGrado,
                'ROL001' // Estudiante
            );
            $this->actoresRepository->crear($actorEstudiante);

            // Crear actor director si se proporciona
            if ($idPersonaDirector) {
                $idActorDirector = IdGenerator::generate('ACT');
                $actorDirector = new Actores(
                    $idActorDirector,
                    $idPersonaDirector,
                    $idTrabajoGrado,
                    'ROL002' // Director
                );
                $this->actoresRepository->crear($actorDirector);
            }

            return [
                'success' => true,
                'id' => $idTrabajoGrado,
                'message' => 'Trabajo de grado creado exitosamente'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al crear trabajo de grado: ' . $e->getMessage()
            ];
        }
    }
}

