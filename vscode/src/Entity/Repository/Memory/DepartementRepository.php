<?php
namespace App\Repository\Memory;

use App\Entity\Departement;
use App\Repository\DepartementRepositoryInterface;

class DepartementRepository implements DepartementRepositoryInterface {

    private array $data = [];
    private static int $idCounter = 1;

    public function save(Departement $departement): void {
        $ref = new \ReflectionClass($departement);
        $prop = $ref->getProperty("id");
        $prop->setAccessible(true);

        if ($prop->getValue($departement) === 0) {
            $prop->setValue($departement, self::$idCounter++);
        }

        $this->data[] = $departement;
    }

    public function findAll(): array {
        return $this->data;
    }

    public function findById(int $id): ?Departement {
        foreach ($this->data as $dep) {
            if ($dep->getId() === $id) return $dep;
        }
        return null;
    }
}
