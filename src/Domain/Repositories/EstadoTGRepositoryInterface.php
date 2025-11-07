<?php
namespace Domain\Repositories;

interface EstadoTGRepositoryInterface {
    public function buscarPorId(string $id): ?\Domain\Entities\EstadoTG;
    public function listarTodos(): array;
    public function listarPorOrden(): array;
}

