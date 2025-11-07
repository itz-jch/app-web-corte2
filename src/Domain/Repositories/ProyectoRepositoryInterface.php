<?php
namespace Domain\Repositories;

use Domain\Entities\Proyecto;

interface ProyectoRepositoryInterface {
    public function crear(Proyecto $proyecto): ?int;
    public function actualizar(Proyecto $proyecto): bool;
    public function buscarPorId(int $id): ?Proyecto;
    public function listarTodos(): array;
    public function listarPorEstudiante(int $estudianteId): array;
    public function listarPorDocente(int $docenteId): array;
    public function eliminar(int $id): bool;
}