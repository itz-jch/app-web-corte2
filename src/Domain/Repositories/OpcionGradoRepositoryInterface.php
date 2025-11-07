<?php
namespace Domain\Repositories;

interface OpcionGradoRepositoryInterface {
    public function buscarPorId(string $id): ?\Domain\Entities\OpcionGrado;
    public function listarTodos(): array;
    public function listarActivos(): array;
}

