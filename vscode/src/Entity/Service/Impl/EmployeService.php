<?php
namespace App\Service\Impl;

use App\Entity\Employe;
use App\Entity\Specialite;
use App\Repository\DepartementRepositoryInterface;
use App\Repository\EmployeRepositoryInterface;
use App\Service\EmployeServiceInterface;

class EmployeService implements EmployeServiceInterface {

    private EmployeRepositoryInterface $repo;
    private DepartementRepositoryInterface $departementRepo;

    public function __construct(
        EmployeRepositoryInterface $repo,
        DepartementRepositoryInterface $departementRepo
    ) {
        $this->repo = $repo;
        $this->departementRepo = $departementRepo;
    }

    public function ajouterEmploye(
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        int $idDepartement
    ): Employe {

        $dep = $this->departementRepo->findById($idDepartement);

        if (!$dep) {
            throw new \Exception("Département introuvable !");
        }

        $emp = new Employe(
            0, $nom, $tel, $salaire, $specialite, $dep
        );

        $this->repo->save($emp);
        $dep->ajouterEmploye($emp);

        return $emp;
    }

    public function listerEmployesParDepartement(int $idDepartement): array {
        return $this->repo->findByDepartementId($idDepartement);
    }
}
