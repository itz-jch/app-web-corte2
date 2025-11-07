<?php
namespace Domain\Entities;

class Estudiante {
    private ?int $id;
    private int $usuarioId;
    private string $codigo;
    private string $programa;
    private ?string $telefono;

    public function __construct(
        ?int $id,
        int $usuarioId,
        string $codigo,
        string $programa,
        ?string $telefono = null
    ) {
        $this->id = $id;
        $this->usuarioId = $usuarioId;
        $this->codigo = $codigo;
        $this->programa = $programa;
        $this->telefono = $telefono;
    }

    public function getId(): ?int { return $this->id; }
    public function getUsuarioId(): int { return $this->usuarioId; }
    public function getCodigo(): string { return $this->codigo; }
    public function getPrograma(): string { return $this->programa; }
    public function getTelefono(): ?string { return $this->telefono; }
}