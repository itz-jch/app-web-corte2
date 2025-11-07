<?php
namespace Application\UseCases\SeguimientoTG;

use Domain\Entities\SeguimientoTG;
use Domain\Entities\TrabajoGrado;
use Domain\Repositories\SeguimientoTGRepositoryInterface;
use Domain\Repositories\TrabajoGradoRepositoryInterface;
use Domain\Repositories\ActoresRepositoryInterface;
use Infrastructure\Helpers\IdGenerator;

class CrearSeguimiento {
    private SeguimientoTGRepositoryInterface $seguimientoRepository;
    private TrabajoGradoRepositoryInterface $trabajoRepository;
    private ActoresRepositoryInterface $actoresRepository;

    public function __construct(
        SeguimientoTGRepositoryInterface $seguimientoRepository,
        TrabajoGradoRepositoryInterface $trabajoRepository,
        ActoresRepositoryInterface $actoresRepository
    ) {
        $this->seguimientoRepository = $seguimientoRepository;
        $this->trabajoRepository = $trabajoRepository;
        $this->actoresRepository = $actoresRepository;
    }

    public function ejecutar(
        string $idTrabajoGrado,
        string $idPersona,
        string $idAccion,
        ?string $resumen = null,
        ?string $idEstadoNuevo = null,
        ?string $numeroOficio = null,
        ?string $fechaOficio = null,
        ?string $nombreDocumento = null,
        ?string $tipoDocumento = null,
        ?string $archivoBase64 = null,
        ?float $calificacion = null,
        ?string $distincion = null,
        ?string $fecha = null,
        ?string $numeroResolucion = null
    ): array {
        try {
            // Buscar trabajo de grado
            $trabajoGrado = $this->trabajoRepository->buscarPorId($idTrabajoGrado);
            if (!$trabajoGrado) {
                return [
                    'success' => false,
                    'message' => 'Trabajo de grado no encontrado'
                ];
            }

            // Buscar actor
            $actor = $this->actoresRepository->buscarPorPersonaYTrabajo($idPersona, $idTrabajoGrado);
            if (!$actor) {
                return [
                    'success' => false,
                    'message' => 'No tienes permisos para agregar seguimiento a este trabajo de grado'
                ];
            }

            $idEstadoAnterior = $trabajoGrado->getIdEstadoActual();

            // Si se cambia el estado, actualizar el trabajo de grado
            if ($idEstadoNuevo && $idEstadoNuevo !== $idEstadoAnterior) {
                $trabajoGrado->setEstado($idEstadoNuevo);
                $this->trabajoRepository->actualizar($trabajoGrado);
            }

            // Crear seguimiento
            $idSeguimiento = IdGenerator::generate('SEG');
            $seguimiento = new SeguimientoTG(
                $idSeguimiento,
                $idTrabajoGrado,
                $actor->getIdActor(),
                $idAccion,
                $resumen,
                $idEstadoAnterior,
                $idEstadoNuevo,
                null, // fecha_registro se setea automáticamente
                $numeroOficio,
                $fechaOficio,
                $nombreDocumento,
                $tipoDocumento,
                $archivoBase64,
                $calificacion,
                $distincion,
                $fecha,
                $numeroResolucion
            );

            $this->seguimientoRepository->crear($seguimiento);

            return [
                'success' => true,
                'id' => $idSeguimiento,
                'message' => 'Seguimiento creado exitosamente'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al crear seguimiento: ' . $e->getMessage()
            ];
        }
    }
}

