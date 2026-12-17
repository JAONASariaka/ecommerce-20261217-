<?php

declare(strict_types=1);

function liste_categories(): array
{
    $db = Flight::db();
    $stmt = $db->query('SELECT id, nom, description, image FROM categorie ORDER BY id ASC');

    return $stmt->fetchAll();
}
