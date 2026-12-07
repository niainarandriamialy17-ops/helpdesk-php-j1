<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket = new Ticket(
    1,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus.",
    "normale",
    "ouvert"
);

$ticket->display();
$ticket->changeTitle("Imprimante hors service");
$ticket->changePriority("haute");
$ticket->close();
$ticket->display();

echo "Titre : " . $ticket->getTitle() . "\n";

$ticket->changeTitle("Imprimante hors service");
echo "Nouveau titre : " . $ticket->getTitle() . "\n";

try {
    $ticket->changeTitle("");
} catch (InvalidArgumentException $e) {
    echo "Exception : titre vide refusé.\n";
}

try {
    $ticket->changePriority("urgente++");
} catch (InvalidArgumentException $e) {
    echo "Exception : priorité urgente++ refusée.\n";
}

$ticket->changePriority("critique");
echo "Priorité : " . $ticket->getPriority() . "\n";

try {
    echo $ticket->title;
} catch (Error $e) {
    echo "PHP refuse l'accès à la propriété privée.\n";
}