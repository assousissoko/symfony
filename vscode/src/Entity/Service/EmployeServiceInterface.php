<?php
namespace App\Service;

use App\Entity\Employe;
use App\Entity\Specialite;

interface EmployeServiceInterface {
    public function ajouterEmploye(
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        int $idDepartement
    ): Employe;

    public function listerEmployesParDepartement(int $idDepartement): array;
}
