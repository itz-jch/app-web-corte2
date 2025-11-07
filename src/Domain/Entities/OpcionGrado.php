<?php
namespace Domain\Entities;

class OpcionGrado {
    private string $idOpcionGrado;
    private string $nombreOpcionGrado;
    private ?string $descripcion;
    private string $estado;
    private ?string $tipoModalidad;
    private string $fechaCreacion;

    public function __construct(
        string $idOpcionGrado,
        string $nombreOpcionGrado,
        string $estado = 'activo',
        ?string $descripcion = null,
        ?string $tipoModalidad = null,
        ?string $fechaCreacion = null
    ) {
        $this->idOpcionGrado = $idOpcionGrado;
        $this->nombreOpcionGrado = $nombreOpcionGrado;
        $this->descripcion = $descripcion;
        $this->estado = $estado;
        $this->tipoModalidad = $tipoModalidad;
        $this->fechaCreacion = $fechaCreacion ?? date('Y-m-d H:i:s');
    }

    public function getIdOpcionGrado(): string { return $this->idOpcionGrado; }
    public function getNombreOpcionGrado(): string { return $this->nombreOpcionGrado; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function getEstado(): string { return $this->estado; }
    public function getTipoModalidad(): ?string { return $this->tipoModalidad; }
    public function getFechaCreacion(): string { return $this->fechaCreacion; }
}

