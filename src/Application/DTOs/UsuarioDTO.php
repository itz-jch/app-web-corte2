<?php
namespace Application\DTOs;

class UsuarioDTO {
    public ?int $id;
    public string $nombre;
    public string $email;
    public string $rol;

    public function __construct(?int $id, string $nombre, string $email, string $rol) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->rol = $rol;
    }

    public static function fromArray(array $data): self {
        return new self(
            $data['id'] ?? null,
            $data['nombre'] ?? '',
            $data['email'] ?? '',
            $data['rol'] ?? 'estudiante'
        );
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'email' => $this->email,
            'rol' => $this->rol
        ];
    }
}