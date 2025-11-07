<?php
namespace Domain\Repositories;

interface ProgramaAcademicoRepositoryInterface {
    public function buscarPorId(string $id): ?\Domain\Entities\ProgramaAcademico;
    public function listarTodos(): array;
    public function listarActivos(): array;
}

