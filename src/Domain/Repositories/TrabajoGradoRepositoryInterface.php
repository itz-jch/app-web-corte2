<?php
namespace Domain\Repositories;

use Domain\Entities\TrabajoGrado;

interface TrabajoGradoRepositoryInterface {
    public function crear(TrabajoGrado $trabajoGrado): string;
    public function actualizar(TrabajoGrado $trabajoGrado): bool;
    public function buscarPorId(string $id): ?TrabajoGrado;
    public function listarTodos(): array;
    public function listarPorPersona(string $idPersona): array;
    public function eliminar(string $id): bool;
}

