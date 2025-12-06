<?php
namespace App\Service;

use App\Entity\Departement;

interface DepartementServiceInterface {
    public function ajouterDepartement(string $nom): Departement;
    public function listerDepartements(): array;
    public function rechercherParId(int $id): ?Departement;
}
