<?php
namespace Application\DTOs;

class ProyectoDTO {
    public ?int $id;
    public string $titulo;
    public string $descripcion;
    public int $estudianteId;
    public ?int $docenteId;
    public string $estado;
    public ?string $fechaInicio;
    public ?string $fechaFin;
    public ?string $estudianteNombre;
    public ?string $docenteNombre;

    public function __construct(
        ?int $id,
        string $titulo,
        string $descripcion,
        int $estudianteId,
        ?int $docenteId,
        string $estado,
        ?string $fechaInicio,
        ?string $fechaFin,
        ?string $estudianteNombre = null,
        ?string $docenteNombre = null
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->estudianteId = $estudianteId;
        $this->docenteId = $docenteId;
        $this->estado = $estado;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->estudianteNombre = $estudianteNombre;
        $this->docenteNombre = $docenteNombre;
    }

    public static function fromArray(array $data): self {
        return new self(
            $data['id'] ?? null,
            $data['titulo'] ?? '',
            $data['descripcion'] ?? '',
            $data['estudiante_id'] ?? 0,
            $data['docente_id'] ?? null,
            $data['estado'] ?? 'propuesta',
            $data['fecha_inicio'] ?? null,
            $data['fecha_fin'] ?? null,
            $data['estudiante_nombre'] ?? null,
            $data['docente_nombre'] ?? null
        );
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'descripcion' => $this->descripcion,
            'estudiante_id' => $this->estudianteId,
            'docente_id' => $this->docenteId,
            'estado' => $this->estado,
            'fecha_inicio' => $this->fechaInicio,
            'fecha_fin' => $this->fechaFin,
            'estudiante_nombre' => $this->estudianteNombre,
            'docente_nombre' => $this->docenteNombre
        ];
    }
}