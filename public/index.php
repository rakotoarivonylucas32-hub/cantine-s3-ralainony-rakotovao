<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/models/Reservation.php';

ini_set('display_errors', '1');
error_reporting(E_ALL);

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => null,
        'type'         => 'succes',
        'saisie'       => [],
        'dateJour'     => '2026-03-02',
    ]);
});

Flight::route('POST /reserver', function () {
    $pdo      = Database::connexion();
    $donnees  = Flight::request()->data->getData();
    $dateJour = '2026-03-02';
    $model    = new Reservation($pdo);

    $erreur = $model->valider($donnees);

    if ($erreur) {
        $message = $erreur;
        $type    = 'erreur';
        $saisie  = $donnees;
    } else {
        $model->creer($donnees, $dateJour);
        $message = 'Réservation enregistrée.';
        $type    = 'succes';
        $saisie  = [];
    }

    Flight::render('accueil', [
        'reservations' => $model->tous(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => $saisie,
        'dateJour'     => $dateJour,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $pdo      = Database::connexion();
    $donnees  = Flight::request()->data->getData();
    $dateJour = trim($donnees['date_jour'] ?? '');
    $model    = new Reservation($pdo);

    [$ok, $message] = $model->annuler($id, $dateJour);

    Flight::render('accueil', [
        'reservations' => $model->tous(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $ok ? 'succes' : 'erreur',
        'saisie'       => [],
        'dateJour'     => $dateJour !== '' ? $dateJour : '2026-03-02',
    ]);
});

Flight::start();