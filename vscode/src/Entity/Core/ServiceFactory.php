<?php
namespace App\Core;

use App\Service\Impl\DepartementService;
use App\Service\Impl\EmployeService;

class ServiceFactory {

    private static ?DepartementService $depService = null;
    private static ?EmployeService $empService = null;

    public static function getDepartementService() {
        if (!self::$depService) {
            self::$depService = new DepartementService(
                RepositoryFactory::getDepartementRepository()
            );
        }
        return self::$depService;
    }

    public static function getEmployeService() {
        if (!self::$empService) {
            self::$empService = new EmployeService(
                RepositoryFactory::getEmployeRepository(),
                RepositoryFactory::getDepartementRepository()
            );
        }
        return self::$empService;
    }
}
