<?php
namespace App\Repository;

use App\Entity\Departement;

interface DepartementRepositoryInterface {
    public function save(Departement $departement): void;
    /** @return Departement[] */
    public function findAll(): array;
    public function findById(int $id): ?Departement;
}
