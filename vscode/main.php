<?php

require_once __DIR__ . "/vendor/autoload.php";

use App\Core\ServiceFactory;
use App\Entity\Specialite;

echo "==============================\n";
echo "   APPLICATION GESTION EMPLOYE\n";
echo "==============================\n\n";

$departementService = ServiceFactory::getDepartementService();
$employeService = ServiceFactory::getEmployeService();

function menu() {
    echo "\n===== MENU PRINCIPAL =====\n";
    echo "1 - Ajouter un Département\n";
    echo "2 - Lister les Départements\n";
    echo "3 - Ajouter un Employé\n";
    echo "4 - Lister les Employés d’un Département\n";
    echo "5 - Quitter\n";
    echo "Votre choix : ";
}

while (true) {
    menu();
    $choix = readline();

    switch ($choix) {

        case "1":
            echo "\n=== Ajouter un Département ===\n";
            $nom = readline("Nom du département : ");

            $dep = $departementService->ajouterDepartement($nom);
            echo "Département ajouté avec ID : " . $dep->getId() . "\n";
            break;

        case "2":
            echo "\n=== Liste des Départements ===\n";
            $liste = $departementService->listerDepartements();

            if (empty($liste)) {
                echo "Aucun département trouvé.\n";
            } else {
                foreach ($liste as $d) {
                    echo "- ID: {$d->getId()} | Nom: {$d->getNom()}\n";
                }
            }
            break;

        case "3":
            echo "\n=== Ajouter un Employé ===\n";

            $nom = readline("Nom : ");
            $tel = readline("Téléphone : ");
            $salaire = (float)readline("Salaire : ");

            echo "Choisissez la spécialité :\n";
            echo "1 - FULLSTACK\n";
            echo "2 - FRONTEND\n";
            echo "3 - BACKEND\n";
            $specialiteChoice = readline("Votre choix : ");

            $specialite = match ($specialiteChoice) {
                "1" => Specialite::FULLSTACK,
                "2" => Specialite::FRONTEND,
                "3" => Specialite::BACKEND,
                default => null
            };

            if ($specialite === null) {
                echo "Spécialité invalide !\n";
                break;
            }

            $idDep = (int)readline("ID du département : ");

            try {
                $emp = $employeService->ajouterEmploye(
                    $nom,
                    $tel,
                    $salaire,
                    $specialite,
                    $idDep
                );

                echo "Employé ajouté avec ID : " . $emp->getId() . "\n";

            } catch (Exception $e) {
                echo "ERREUR : " . $e->getMessage() . "\n";
            }

            break;

        case "4":
            echo "\n=== Liste des Employés d’un Département ===\n";
            $idDep = (int)readline("ID du département : ");

            $liste = $employeService->listerEmployesParDepartement($idDep);

            if (empty($liste)) {
                echo "Aucun employé trouvé ou département vide.\n";
            } else {
                foreach ($liste as $e) {
                    echo "- ID: {$e->getId()} | Nom: {$e->getNom()} | Tel: {$e->getTel()} | Spécialité: {$e->getSpecialite()->value}\n";
                }
            }

            break;

        case "5":
            echo "\nAu revoir \n";
            exit;

        default:
            echo "Option invalide !\n";
    }
}
