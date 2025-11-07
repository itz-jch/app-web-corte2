<?php
namespace Domain\Entities;

class SeguimientoTG {
    private string $idSeguimiento;
    private string $idTrabajoGrado;
    private string $idActor;
    private string $fechaRegistro;
    private string $idAccion;
    private ?string $resumen;
    private ?string $idEstadoAnterior;
    private ?string $idEstadoNuevo;
    private ?string $numeroOficio;
    private ?string $fechaOficio;
    private ?string $nombreDocumento;
    private ?string $tipoDocumento;
    private ?string $archivo; // Base64 o path
    private ?float $calificacion;
    private ?string $distincion;
    private ?string $fecha;
    private ?string $numeroResolucion;

    public function __construct(
        string $idSeguimiento,
        string $idTrabajoGrado,
        string $idActor,
        string $idAccion,
        ?string $resumen = null,
        ?string $idEstadoAnterior = null,
        ?string $idEstadoNuevo = null,
        ?string $fechaRegistro = null,
        ?string $numeroOficio = null,
        ?string $fechaOficio = null,
        ?string $nombreDocumento = null,
        ?string $tipoDocumento = null,
        ?string $archivo = null,
        ?float $calificacion = null,
        ?string $distincion = null,
        ?string $fecha = null,
        ?string $numeroResolucion = null
    ) {
        $this->idSeguimiento = $idSeguimiento;
        $this->idTrabajoGrado = $idTrabajoGrado;
        $this->idActor = $idActor;
        $this->fechaRegistro = $fechaRegistro ?? date('Y-m-d H:i:s');
        $this->idAccion = $idAccion;
        $this->resumen = $resumen;
        $this->idEstadoAnterior = $idEstadoAnterior;
        $this->idEstadoNuevo = $idEstadoNuevo;
        $this->numeroOficio = $numeroOficio;
        $this->fechaOficio = $fechaOficio;
        $this->nombreDocumento = $nombreDocumento;
        $this->tipoDocumento = $tipoDocumento;
        $this->archivo = $archivo;
        $this->calificacion = $calificacion;
        $this->distincion = $distincion;
        $this->fecha = $fecha;
        $this->numeroResolucion = $numeroResolucion;
    }

    public function getIdSeguimiento(): string { return $this->idSeguimiento; }
    public function getIdTrabajoGrado(): string { return $this->idTrabajoGrado; }
    public function getIdActor(): string { return $this->idActor; }
    public function getFechaRegistro(): string { return $this->fechaRegistro; }
    public function getIdAccion(): string { return $this->idAccion; }
    public function getResumen(): ?string { return $this->resumen; }
    public function getIdEstadoAnterior(): ?string { return $this->idEstadoAnterior; }
    public function getIdEstadoNuevo(): ?string { return $this->idEstadoNuevo; }
    public function getNumeroOficio(): ?string { return $this->numeroOficio; }
    public function getFechaOficio(): ?string { return $this->fechaOficio; }
    public function getNombreDocumento(): ?string { return $this->nombreDocumento; }
    public function getTipoDocumento(): ?string { return $this->tipoDocumento; }
    public function getArchivo(): ?string { return $this->archivo; }
    public function getCalificacion(): ?float { return $this->calificacion; }
    public function getDistincion(): ?string { return $this->distincion; }
    public function getFecha(): ?string { return $this->fecha; }
    public function getNumeroResolucion(): ?string { return $this->numeroResolucion; }
}

