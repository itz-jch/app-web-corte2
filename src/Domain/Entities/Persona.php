<?php
namespace Domain\Entities;

class Persona {
    private string $idPersona;
    private string $nombres;
    private string $apellidos;
    private string $idTipoDocIdentidad;
    private string $numDocIdentidad;
    private ?string $numeroCelular;
    private string $fechaRegistro;
    private string $correoElectronico;
    private string $password;
    private ?string $token;
    private bool $confirmed;
    private ?string $ultimoAcceso;
    private int $intentosFallidos;
    private ?string $bloqueadoHasta;

    public function __construct(
        string $idPersona,
        string $nombres,
        string $apellidos,
        string $idTipoDocIdentidad,
        string $numDocIdentidad,
        string $correoElectronico,
        string $password,
        ?string $numeroCelular = null,
        ?string $fechaRegistro = null,
        ?string $token = null,
        bool $confirmed = false,
        ?string $ultimoAcceso = null,
        int $intentosFallidos = 0,
        ?string $bloqueadoHasta = null
    ) {
        $this->idPersona = $idPersona;
        $this->nombres = $nombres;
        $this->apellidos = $apellidos;
        $this->idTipoDocIdentidad = $idTipoDocIdentidad;
        $this->numDocIdentidad = $numDocIdentidad;
        $this->numeroCelular = $numeroCelular;
        $this->fechaRegistro = $fechaRegistro ?? date('Y-m-d H:i:s');
        $this->correoElectronico = $correoElectronico;
        $this->password = $password;
        $this->token = $token;
        $this->confirmed = $confirmed;
        $this->ultimoAcceso = $ultimoAcceso;
        $this->intentosFallidos = $intentosFallidos;
        $this->bloqueadoHasta = $bloqueadoHasta;
    }

    public function getIdPersona(): string { return $this->idPersona; }
    public function getNombres(): string { return $this->nombres; }
    public function getApellidos(): string { return $this->apellidos; }
    public function getNombreCompleto(): string { return $this->nombres . ' ' . $this->apellidos; }
    public function getIdTipoDocIdentidad(): string { return $this->idTipoDocIdentidad; }
    public function getNumDocIdentidad(): string { return $this->numDocIdentidad; }
    public function getNumeroCelular(): ?string { return $this->numeroCelular; }
    public function getFechaRegistro(): string { return $this->fechaRegistro; }
    public function getCorreoElectronico(): string { return $this->correoElectronico; }
    public function getPassword(): string { return $this->password; }
    public function getToken(): ?string { return $this->token; }
    public function isConfirmed(): bool { return $this->confirmed; }
    public function getUltimoAcceso(): ?string { return $this->ultimoAcceso; }
    public function getIntentosFallidos(): int { return $this->intentosFallidos; }
    public function getBloqueadoHasta(): ?string { return $this->bloqueadoHasta; }

    public function setPassword(string $password): void {
        $this->password = password_hash($password, PASSWORD_BCRYPT);
    }

    public function verificarPassword(string $password): bool {
        return password_verify($password, $this->password);
    }

    public function toArray(): array {
        return [
            'id' => $this->idPersona,
            'nombres' => $this->nombres,
            'apellidos' => $this->apellidos,
            'nombre' => $this->getNombreCompleto(),
            'email' => $this->correoElectronico,
            'rol' => 'estudiante' // Por defecto, se puede actualizar desde actores
        ];
    }
}

