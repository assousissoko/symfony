<?php
namespace App\Repository;

use App\Entity\Employe;

interface EmployeRepositoryInterface {
    public function save(Employe $employe): void;
    /** @return Employe[] */
    public function findAll(): array;
    /** @return Employe[] */
    public function findByDepartementId(int $idDepartement): array;
}
