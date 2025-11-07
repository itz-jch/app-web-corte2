<?php
namespace Domain\Entities;

class AccionSeg {
    private string $idAccion;
    private string $tipoAccion;
    private ?string $descripcion;

    public function __construct(
        string $idAccion,
        string $tipoAccion,
        ?string $descripcion = null
    ) {
        $this->idAccion = $idAccion;
        $this->tipoAccion = $tipoAccion;
        $this->descripcion = $descripcion;
    }

    public function getIdAccion(): string { return $this->idAccion; }
    public function getTipoAccion(): string { return $this->tipoAccion; }
    public function getDescripcion(): ?string { return $this->descripcion; }
}

