<?php

require_once __DIR__ . '/src/Ticket.php';
require_once __DIR__ . '/src/Client.php';
require_once __DIR__ . '/src/Comment.php';
require_once __DIR__ . '/src/Contract/NotifiableInterface.php';

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}
$client = new Client(
    1,
    "Alice Martin",
    "alice@example.com"
);

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume plus.",
    "haute",
    "ouvert",
    $client
);

$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi-Fi",
    "Impossible de se connecter au réseau Wi-Fi.",
    "normale",
    "ouvert",
    $client
);
$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "Impossible d'accéder à la messagerie.",
    "critique",
    "ouvert",
    $client
);
$comment = new Comment(
    1,
    1,
    "Le problème est en cours de vérification.",
    $client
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

assert($ticket1 instanceof NotifiableInterface);
assert($comment instanceof NotifiableInterface);    

echo "\n NOTIFICATIONS \n";

displayNotification($ticket1);
displayNotification($comment);

$items = [
    $ticket1,
    $ticket2,
    $ticket3,
    $comment
];

foreach ($items as $item) {
    displayNotification($item);
}
