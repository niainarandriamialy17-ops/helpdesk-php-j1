<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

$repository = new UserRepository();
$service = new AuthService($repository);

$user = $service->authenticate(
    "connexion@test.com",
    "MotDePasseTest123!"
);

if ($user !== null) {
    echo "Connexion avec identifiants valides : OK\n";
} else {
    echo "Connexion valide : ECHEC\n";
}

$user = $service->authenticate(
    "inconnu@test.com",
    "MotDePasseTest123!"
);

echo $user === null
    ? "Email inconnu : refuse (OK)\n"
    : "Email inconnu : ECHEC\n";

$user = $service->authenticate(
    "connexion@test.com",
    "MauvaisMotDePasse"
);

echo $user === null
    ? "Mot de passe incorrect : refuse (OK)\n"
    : "Mot de passe incorrect : ECHEC\n";
