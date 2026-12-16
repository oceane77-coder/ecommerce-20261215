<?php
function liste_categories()
{
    $chemin = __DIR__ . '/../../data/shop.db';
    $pdo = new PDO('sqlite:' . $chemin);

    $resultat = $pdo->query('SELECT * FROM categorie');

    $categories = $resultat->fetchAll();

    return $categories;
}

function page($vue, $donnees = [])
{
    $categories = liste_categories();

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');

    Flight::render('layout', ['titre' => 'Hexashop']);
}