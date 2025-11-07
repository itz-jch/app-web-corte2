<?php
namespace Domain\Entities;

class TrabajoGrado {
    private string $idTrabajoGrado;
    private string $tituloTrabajo;
    private ?string $fechaFinEstima;
    private string $fechaInicio;
    private ?string $resumen;
    private string $idOpcionGrado;
    private string $idEstadoActual;
    private string $fechaRegistro;
    private ?string $idEmpresaPractica;
    private string $idProgramaAcademico;

    public function __construct(
        string $idTrabajoGrado,
        string $tituloTrabajo,
        string $fechaInicio,
        string $idOpcionGrado,
        string $idEstadoActual,
        string $idProgramaAcademico,
        ?string $resumen = null,
        ?string $fechaFinEstima = null,
        ?string $idEmpresaPractica = null,
        ?string $fechaRegistro = null
    ) {
        $this->idTrabajoGrado = $idTrabajoGrado;
        $this->tituloTrabajo = $tituloTrabajo;
        $this->fechaFinEstima = $fechaFinEstima;
        $this->fechaInicio = $fechaInicio;
        $this->resumen = $resumen;
        $this->idOpcionGrado = $idOpcionGrado;
        $this->idEstadoActual = $idEstadoActual;
        $this->fechaRegistro = $fechaRegistro ?? date('Y-m-d H:i:s');
        $this->idEmpresaPractica = $idEmpresaPractica;
        $this->idProgramaAcademico = $idProgramaAcademico;
    }

    public function getIdTrabajoGrado(): string { return $this->idTrabajoGrado; }
    public function getTituloTrabajo(): string { return $this->tituloTrabajo; }
    public function getFechaFinEstima(): ?string { return $this->fechaFinEstima; }
    public function getFechaInicio(): string { return $this->fechaInicio; }
    public function getResumen(): ?string { return $this->resumen; }
    public function getIdOpcionGrado(): string { return $this->idOpcionGrado; }
    public function getIdEstadoActual(): string { return $this->idEstadoActual; }
    public function getFechaRegistro(): string { return $this->fechaRegistro; }
    public function getIdEmpresaPractica(): ?string { return $this->idEmpresaPractica; }
    public function getIdProgramaAcademico(): string { return $this->idProgramaAcademico; }

    public function setEstado(string $idEstado): void {
        $this->idEstadoActual = $idEstado;
    }

    public function setResumen(?string $resumen): void {
        $this->resumen = $resumen;
    }

    public function setFechaFinEstima(?string $fechaFinEstima): void {
        $this->fechaFinEstima = $fechaFinEstima;
    }
}

