<?php

require_once __DIR__ . '/src/Ticket.php';

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume plus.",
    "haute",
    "ouvert"
);

$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi-Fi",
    "Impossible de se connecter au réseau Wi-Fi.",
    "normale",
    "ouvert"
);
$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "Impossible d'accéder à la messagerie.",
    "critique",
    "ouvert"
);


echo "TICKETS INITIAUX\n";

$ticket1->display();
$ticket2->display();
$ticket3->display();


$ticket1->changePriority("critique");

$ticket2->changeTitle("Connexion Wi-Fi indisponible");

$ticket3->close();

try {
    $ticket1->changePriority("urgente++");
} catch (InvalidArgumentException $e) {
    echo "Priorité invalide refusée.\n";
}


echo "\n ETATS FINAUX \n";

$ticket1->display();
$ticket2->display();
$ticket3->display();

echo "Priorité finale du ticket 1 : "
    . $ticket1->getPriority() . "\n";
