<?php
namespace Domain\Repositories;

use Domain\Entities\Persona;

interface PersonaRepositoryInterface {
    public function crear(Persona $persona): string;
    public function actualizar(Persona $persona): bool;
    public function buscarPorId(string $id): ?Persona;
    public function buscarPorEmail(string $email): ?Persona;
    public function buscarPorDocumento(string $numDoc): ?Persona;
    public function listarTodos(): array;
}

