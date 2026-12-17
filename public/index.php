<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/models/categories.php';

// Configuration du dossier des vues
Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Connexion à la base de données SQLite
$db = new PDO('sqlite:' . __DIR__ . '/../data/shop.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

Flight::register('db', PDO::class, [], function () use ($db) {
    return $db;
});

// Fonction de rendu commune qui passe automatiquement $categories à toutes les vues
function page(string $vue, array $donnees = []): void
{
    $categories = liste_categories();

    $header = Flight::view()->fetch('partials/header', ['categories' => $categories]);
    $contenu = Flight::view()->fetch($vue, array_merge(['categories' => $categories], $donnees));
    $footer = Flight::view()->fetch('partials/footer', ['categories' => $categories]);

    Flight::render('layout', [
        'header' => $header,
        'contenu' => $contenu,
        'footer' => $footer,
    ]);
}

// Route de la page d'accueil
Flight::route('GET /', function () {
    page('home');
});

// Démarrage de FlightPHP
Flight::start();
