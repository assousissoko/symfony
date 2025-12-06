<?php
namespace App\Repository\Memory;

use App\Entity\Employe;
use App\Repository\EmployeRepositoryInterface;

class EmployeRepository implements EmployeRepositoryInterface {

    private array $data = [];
    private static int $idCounter = 1;

    public function save(Employe $employe): void {
        $ref = new \ReflectionClass($employe);
        $prop = $ref->getProperty("id");
        $prop->setAccessible(true);

        if ($prop->getValue($employe) === 0) {
            $prop->setValue($employe, self::$idCounter++);
        }

        $this->data[] = $employe;
    }

    public function findAll(): array {
        return $this->data;
    }

    public function findByDepartementId(int $idDepartement): array {
        return array_filter($this->data, fn($e) =>
            $e->getDepartement()->getId() === $idDepartement
        );
    }
}
