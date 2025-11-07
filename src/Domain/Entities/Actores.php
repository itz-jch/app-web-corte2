<?php
namespace Domain\Entities;

class Actores {
    private string $idActor;
    private string $idPersona;
    private string $idTrabajoGrado;
    private string $idTipoRol;
    private string $fechaAsignacion;
    private ?string $fechaRetiro;
    private string $estado;
    private ?string $observaciones;

    public function __construct(
        string $idActor,
        string $idPersona,
        string $idTrabajoGrado,
        string $idTipoRol,
        string $estado = 'activo',
        ?string $fechaAsignacion = null,
        ?string $fechaRetiro = null,
        ?string $observaciones = null
    ) {
        $this->idActor = $idActor;
        $this->idPersona = $idPersona;
        $this->idTrabajoGrado = $idTrabajoGrado;
        $this->idTipoRol = $idTipoRol;
        $this->fechaAsignacion = $fechaAsignacion ?? date('Y-m-d H:i:s');
        $this->fechaRetiro = $fechaRetiro;
        $this->estado = $estado;
        $this->observaciones = $observaciones;
    }

    public function getIdActor(): string { return $this->idActor; }
    public function getIdPersona(): string { return $this->idPersona; }
    public function getIdTrabajoGrado(): string { return $this->idTrabajoGrado; }
    public function getIdTipoRol(): string { return $this->idTipoRol; }
    public function getFechaAsignacion(): string { return $this->fechaAsignacion; }
    public function getFechaRetiro(): ?string { return $this->fechaRetiro; }
    public function getEstado(): string { return $this->estado; }
    public function getObservaciones(): ?string { return $this->observaciones; }

    public function setEstado(string $estado): void {
        $this->estado = $estado;
    }

    public function setFechaRetiro(?string $fechaRetiro): void {
        $this->fechaRetiro = $fechaRetiro;
    }
}

