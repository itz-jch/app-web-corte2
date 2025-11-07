<?php
namespace Domain\Repositories;

use Domain\Entities\SeguimientoTG;

interface SeguimientoTGRepositoryInterface {
    public function crear(SeguimientoTG $seguimiento): string;
    public function buscarPorId(string $id): ?SeguimientoTG;
    public function listarPorTrabajoGrado(string $idTrabajoGrado): array;
    public function listarPorActor(string $idActor): array;
    public function eliminar(string $id): bool;
}

