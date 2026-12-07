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
