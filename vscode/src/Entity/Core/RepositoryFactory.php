<?php
namespace App\Core;

use App\Repository\Memory\DepartementRepository;
use App\Repository\Memory\EmployeRepository;

class RepositoryFactory {

    private static ?DepartementRepository $depRepo = null;
    private static ?EmployeRepository $empRepo = null;

    public static function getDepartementRepository() {
        if (!self::$depRepo) self::$depRepo = new DepartementRepository();
        return self::$depRepo;
    }

    public static function getEmployeRepository() {
        if (!self::$empRepo) self::$empRepo = new EmployeRepository();
        return self::$empRepo;
    }
}
