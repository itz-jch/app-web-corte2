<?php
namespace Domain\Repositories;

use Domain\Entities\Actores;

interface ActoresRepositoryInterface {
    public function crear(Actores $actor): string;
    public function actualizar(Actores $actor): bool;
    public function buscarPorId(string $id): ?Actores;
    public function buscarPorTrabajoGrado(string $idTrabajoGrado): array;
    public function buscarPorPersonaYTrabajo(string $idPersona, string $idTrabajoGrado): ?Actores;
    public function buscarPorPersona(string $idPersona): array;
    public function eliminar(string $id): bool;
}

