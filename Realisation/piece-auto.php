<?php

function get_produits()
{
    $file = __DIR__ . "/data/produits.json";

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);

    $produits = json_decode($content, true);

    return $produits;
}

$produits = get_produits();

require('piece-auto-html.php');

?>