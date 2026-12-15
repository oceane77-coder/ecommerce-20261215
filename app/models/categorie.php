<?php
function liste_categories(){
    $chemin = __DIR__ . '/../../data/shop.db';
    $pdo=new PDO('sqlite:' . $chemin);

    $resultat=$pdo->query('SELECT * FROM categorie');
    $res = $resultat->fetchAll();
    return $res;
    
}

function page($vue){
    $categ=liste_categories();
    $contenu= __DIR__ . '/../views/' . $vue . '.php';
    include __DIR__ . '/../views/layout.php';
}