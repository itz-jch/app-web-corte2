<?php
namespace Domain\Entities;

class ProgramaAcademico {
    private string $idPrograma;
    private string $nombrePrograma;
    private string $idNivelFormacion;
    private string $estado;
    private string $idFacultad;

    public function __construct(
        string $idPrograma,
        string $nombrePrograma,
        string $idNivelFormacion,
        string $idFacultad,
        string $estado = 'activo'
    ) {
        $this->idPrograma = $idPrograma;
        $this->nombrePrograma = $nombrePrograma;
        $this->idNivelFormacion = $idNivelFormacion;
        $this->estado = $estado;
        $this->idFacultad = $idFacultad;
    }

    public function getIdPrograma(): string { return $this->idPrograma; }
    public function getNombrePrograma(): string { return $this->nombrePrograma; }
    public function getIdNivelFormacion(): string { return $this->idNivelFormacion; }
    public function getEstado(): string { return $this->estado; }
    public function getIdFacultad(): string { return $this->idFacultad; }
}

