<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Models\ReservationModel;
use Bungalows\Services\ReservationService;

function ouvrirConnexion(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 0'); // refuse immédiatement si verrouillé
    return $db;
}

function preparerBase(string $fichier): void
{
    @unlink($fichier);
    $db = ouvrirConnexion($fichier);
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
}

function compterConflits(PDO $db): int
{
    $stmt = $db->query(
        "SELECT COUNT(*) FROM reservation
             WHERE id_bungalow = 2 AND statut = 'CONFIRMEE'
               AND arrivee = '2027-08-10' AND depart = '2027-08-15'"
    );
    return (int) $stmt->fetchColumn();
}

$fichier = sys_get_temp_dir() . '/bungalows-concurrence.sqlite';
$jour = '2026-12-18';

// =========================================================
// (a) SANS VERROU : les deux clients vérifient puis insèrent
// =========================================================
echo "=== (a) Sans verrou ===\n";
preparerBase($fichier);
$db1 = ouvrirConnexion($fichier);
$db2 = ouvrirConnexion($fichier);
$m1 = new ReservationModel($db1);
$m2 = new ReservationModel($db2);

$libre1 = $m1->estLibre(2, '2027-08-10', '2027-08-15');
$libre2 = $m2->estLibre(2, '2027-08-10', '2027-08-15');
echo "Client 1 voit libre : " . ($libre1 ? 'OUI' : 'NON') . "\n";
echo "Client 2 voit libre : " . ($libre2 ? 'OUI' : 'NON') . "\n";

if ($libre1) {
    $m1->inserer(2, 'Client 1', 'c1@exemple.mg', '2027-08-10', '2027-08-15', 2, 0, 1458000, 20000, 438000, $jour);
}
if ($libre2) {
    $m2->inserer(2, 'Client 2', 'c2@exemple.mg', '2027-08-10', '2027-08-15', 2, 0, 1458000, 20000, 438000, $jour);
}
echo "Nombre de reservations en base : " . compterConflits($db1) . " (DOUBLE RESERVATION !)\n\n";

// =========================================================
// (b) AVEC VERROU : BEGIN IMMEDIATE via ReservationService
// =========================================================
echo "=== (b) Avec verrou (BEGIN IMMEDIATE) ===\n";
preparerBase($fichier);
$db1 = ouvrirConnexion($fichier);
$db2 = ouvrirConnexion($fichier);
$m1 = new ReservationModel($db1);

$demande2 = [
    'id_bungalow' => 2,
    'nom_client'  => 'Client 2',
    'email'       => 'c2@exemple.mg',
    'arrivee'     => '2027-08-10',
    'depart'      => '2027-08-15',
    'adultes'     => 2,
    'enfants'     => 0,
];

// Client 1 démarre sa transaction verrouillée et vérifie la disponibilité
$db1->exec('BEGIN IMMEDIATE');
$libre1 = $m1->estLibre(2, '2027-08-10', '2027-08-15');
echo "Client 1 verrouille la base (BEGIN IMMEDIATE) et voit libre : " . ($libre1 ? 'OUI' : 'NON') . "\n";

// Pendant que Client 1 n'a pas encore fait COMMIT, Client 2 tente ReservationService::reserver()
try {
    ReservationService::reserver($db2, $demande2, $jour);
    echo "Client 2 pendant transaction de Client 1 : ACCEPTE (anormal)\n";
} catch (PDOException $e) {
    echo "Client 2 pendant transaction de Client 1 : BLOQUE (" . $e->getMessage() . ")\n";
}

// Client 1 insère et valide
$m1->inserer(2, 'Client 1', 'c1@exemple.mg', '2027-08-10', '2027-08-15', 2, 0, 1458000, 20000, 438000, $jour);
$db1->exec('COMMIT');
echo "Client 1 insere et fait COMMIT.\n";

// Client 2 réessaie après le COMMIT : refusé par R2 (bungalow occupé)
$res2 = ReservationService::reserver($db2, $demande2, $jour);
echo "Client 2 apres COMMIT : " . ($res2['ok'] ? 'ACCEPTE' : 'REFUSE (' . implode(', ', $res2['erreurs']) . ')') . "\n";
echo "Nombre de reservations en base : " . compterConflits($db1) . " (aucune double reservation)\n";

$db1 = $db2 = null;
@unlink($fichier);
