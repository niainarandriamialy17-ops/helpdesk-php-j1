
<?php

require_once __DIR__ . '/../src/User.php';
require_once __DIR__ . '/../src/Technician.php';
require_once __DIR__ . '/../src/Comment.php';
require_once __DIR__ . '/../src/Ticket.php';

$user = new User(1, "Alice", "alice@test.com");
$technician = new Technician(2, "Karim", "karim@test.com", "Réseau");

$ticket = new Ticket(
    1,
    "Problème ordinateur",
    "L'ordinateur ne démarre plus.",
    "haute",
    "ouvert",
    $user
);

if ($ticket->getCreator() !== $user) {
    throw new Exception("Erreur : créateur incorrect.");
}

if ($ticket->getAssignedTechnician() !== null) {
    throw new Exception("Erreur : le ticket devrait être sans technicien.");
}

$ticket->assignTo($technician);

if ($ticket->getAssignedTechnician() !== $technician) {
    throw new Exception("Erreur : technicien incorrect.");
}

$comment1 = new Comment(1, "Demande reçue.", $user);
$comment2 = new Comment(2, "Je vérifie.", $technician);

$ticket->addComment($comment1);
$ticket->addComment($comment2);

if (count($ticket->getComments()) !== 2) {
    throw new Exception("Erreur : nombre de commentaires incorrect.");
}

if (
    $ticket->getComments()[0] !== $comment1 ||
    $ticket->getComments()[1] !== $comment2
) {
    throw new Exception("Erreur : commentaires incorrects.");
}

echo "Tests réussis !";
