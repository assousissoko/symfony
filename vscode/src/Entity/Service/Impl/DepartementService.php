<?php
namespace App\Service\Impl;

use App\Entity\Departement;
use App\Repository\DepartementRepositoryInterface;
use App\Service\DepartementServiceInterface;

class DepartementService implements DepartementServiceInterface {

    private DepartementRepositoryInterface $repo;

    public function __construct(DepartementRepositoryInterface $repo) {
        $this->repo = $repo;
    }

    public function ajouterDepartement(string $nom): Departement {
        $dep = new Departement(0, $nom);
        $this->repo->save($dep);
        return $dep;
    }

    public function listerDepartements(): array {
        return $this->repo->findAll();
    }

    public function rechercherParId(int $id): ?Departement {
        return $this->repo->findById($id);
    }
}
