<?php
namespace Domain\Repositories;

interface AccionSegRepositoryInterface {
    public function buscarPorId(string $id): ?\Domain\Entities\AccionSeg;
    public function listarTodos(): array;
}

