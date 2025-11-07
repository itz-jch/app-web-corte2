<?php
namespace Application\DTOs;

class EstudianteDTO {
    public ?int $id;
    public int $usuarioId;
    public string $codigo;
    public string $programa;
    public ?string $telefono;
    public ?string $nombre;
    public ?string $email;

    public function __construct(
        ?int $id,
        int $usuarioId,
        string $codigo,
        string $programa,
        ?string $telefono = null,
        ?string $nombre = null,
        ?string $email = null
    ) {
        $this->id = $id;
        $this->usuarioId = $usuarioId;
        $this->codigo = $codigo;
        $this->programa = $programa;
        $this->telefono = $telefono;
        $this->nombre = $nombre;
        $this->email = $email;
    }

    public static function fromArray(array $data): self {
        return new self(
            $data['id'] ?? null,
            $data['usuario_id'] ?? 0,
            $data['codigo'] ?? '',
            $data['programa'] ?? '',
            $data['telefono'] ?? null,
            $data['nombre'] ?? null,
            $data['email'] ?? null
        );
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'usuario_id' => $this->usuarioId,
            'codigo' => $this->codigo,
            'programa' => $this->programa,
            'telefono' => $this->telefono,
            'nombre' => $this->nombre,
            'email' => $this->email
        ];
    }
}