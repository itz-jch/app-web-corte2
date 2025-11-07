<?php
namespace Domain\Entities;

class EstadoTG {
    private string $idEstadoTG;
    private string $nombreEstado;
    private ?string $descripcion;
    private int $orden;

    public function __construct(
        string $idEstadoTG,
        string $nombreEstado,
        int $orden,
        ?string $descripcion = null
    ) {
        $this->idEstadoTG = $idEstadoTG;
        $this->nombreEstado = $nombreEstado;
        $this->descripcion = $descripcion;
        $this->orden = $orden;
    }

    public function getIdEstadoTG(): string { return $this->idEstadoTG; }
    public function getNombreEstado(): string { return $this->nombreEstado; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function getOrden(): int { return $this->orden; }
}

