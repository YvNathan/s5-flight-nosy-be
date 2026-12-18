<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Controllers\BungalowController;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::route('GET /', [BungalowController::class, 'accueil']);
Flight:: route('POST /devis', [BungalowController::class, 'devis']);

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
//   POST /reserver       enregistre la réservation

Flight::route('POST /reserver', [BungalowController::class, 'reserver']);
//   POST /annuler/@id    annule une réservation
Flight::route('POST /annuler/@id', [BungalowController::class, 'annuler']);

Flight::route('POST /prochaine', [BungalowController::class, 'prochaine']);

Flight::start();
