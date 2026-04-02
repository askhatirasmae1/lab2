<?php
declare(strict_types=1);

// ------------ Étape 1 — Autoload ------------
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../src/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// ------------ Étape 2 & 3 — Entités Filiere & Etudiant ------------
use App\Entity\Filiere;
use App\Entity\Etudiant;

// Création filières
$f1 = new Filiere(1, "Mathématique");
$f2 = new Filiere(2, "Info");

// ------------ Étape 4 — Test validations ------------
try {
    $bad = new Etudiant(null, "", "notmail", $f1);
} catch (\InvalidArgumentException $ex) {
    echo "Erreur capturée : " . $ex->getMessage() . "<br>";
}

// ------------ Étape 7 — Scénario CRUD ------------
use App\Repository\FakeEtudiantRepository;

$repo = new FakeEtudiantRepository();

// Création étudiants
$e1 = new Etudiant(null, "Ahmed", "ahmed@test.com", $f1);
$e2 = new Etudiant(null, "Asmae", "asmae@test.com", $f2);

// Insertion
$repo->save($e1);
$repo->save($e2);

echo "Insertion:<br>";
foreach ($repo->findAll() as $e) {
    echo $e->getId() . " - " . $e->getNom() . " (" . $e->getFiliere()->getLibelle() . ")<br>";
}

// Modification
$e1->setNom("Ahmed Ali");
$repo->save($e1);

echo "Modification:<br>";
echo $repo->findById($e1->getId())->getNom() . "<br>";

// Suppression
$repo->delete($e2->getId());

echo "Suppression:<br>";
foreach ($repo->findAll() as $e) {
    echo $e->getNom() . "<br>";
}