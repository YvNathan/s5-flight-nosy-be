<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;

// Base neuve en mémoire + données de démo + déclencheur
$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/seed.sql'));
$db->exec(file_get_contents(__DIR__ . '/bonus-declencheur.sql'));

$inserer = function (string $nom, string $arrivee, string $depart, string $statut = 'CONFIRMEE') use ($db): void {
    $stmt = $db->prepare(
        "INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
             VALUES
                (2, :nom, 'test@exemple.mg', :arrivee, :depart, 2, 0, :statut, 1000000, 20000, 300000, '2026-12-18')"
    );
    $stmt->execute([
        ':nom'     => $nom,
        ':arrivee' => $arrivee,
        ':depart'  => $depart,
        ':statut'  => $statut,
    ]);
};

echo "=== Test du déclencheur bonus-declencheur.sql ===\n";

// 1. Premier INSERT direct : Vanille du 10 au 15 août 2027 -> doit passer
$inserer('Client 1', '2027-08-10', '2027-08-15');
echo "1) INSERT direct 10 -> 15 août : ACCEPTE\n";

// 2. Deuxième INSERT direct qui chevauche (13 -> 17 août) -> doit lever CHEVAUCHEMENT
try {
    $inserer('Client 2', '2027-08-13', '2027-08-17');
    echo "2) INSERT direct 13 -> 17 août : ACCEPTE (anormal !)\n";
} catch (PDOException $e) {
    echo "2) INSERT direct 13 -> 17 août : REFUSE (" . $e->getMessage() . ")\n";
}

// 3. Troisième INSERT direct collé (15 -> 18 août, arrivée = départ) -> doit passer
$inserer('Client 3', '2027-08-15', '2027-08-18');
echo "3) INSERT direct 15 -> 18 août (départ = arrivée) : ACCEPTE\n";
