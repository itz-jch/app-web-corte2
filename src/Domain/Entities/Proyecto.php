<?php
namespace Domain\Entities;

class Proyecto {
    private ?int $id;
    private string $titulo;
    private string $descripcion;
    private int $estudianteId;
    private ?int $docenteId;
    private string $estado;
    private ?string $fechaInicio;
    private ?string $fechaFin;

    public function __construct(
        ?int $id,
        string $titulo,
        string $descripcion,
        int $estudianteId,
        ?int $docenteId = null,
        string $estado = 'propuesta',
        ?string $fechaInicio = null,
        ?string $fechaFin = null
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->estudianteId = $estudianteId;
        $this->docenteId = $docenteId;
        $this->estado = $estado;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
    }

    public function getId(): ?int { return $this->id; }
    public function getTitulo(): string { return $this->titulo; }
    public function getDescripcion(): string { return $this->descripcion; }
    public function getEstudianteId(): int { return $this->estudianteId; }
    public function getDocenteId(): ?int { return $this->docenteId; }
    public function getEstado(): string { return $this->estado; }
    public function getFechaInicio(): ?string { return $this->fechaInicio; }
    public function getFechaFin(): ?string { return $this->fechaFin; }
}