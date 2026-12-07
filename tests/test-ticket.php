<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume pas.",
    "haute",
    "ouvert"
);

$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "La messagerie affiche un message d'erreur.",
    "normale",
    "ouvert"

);

echo $ticket1->title . "\n"; 
echo $ticket2->title . "\n";