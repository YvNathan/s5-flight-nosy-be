<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Controllers\BungallowController;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::route('GET /', [BungallowController::class, 'accueil']);
Flight:: route('POST /devis', [BungallowController::class, 'devis']);

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation
Flight::route('POST /annuler/@id', [BungallowController::class, 'annuler']);

Flight::start();
