<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;

try {
    $connection = Database::getConnection();

    echo "Connexion à la base de données réussie !";

    $connection2 = Database::getConnection();

    if ($connection === $connection2) {
        echo "\nLa connexion est bien réutilisée.";
    } else {
        echo "\nLes connexions sont différentes.";
    }

} catch (RuntimeException $e) {
    echo $e->getMessage();
}
