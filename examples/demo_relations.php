
<?php

require_once __DIR__ . '/../src/User.php';
require_once __DIR__ . '/../src/Technician.php';
require_once __DIR__ . '/../src/Comment.php';
require_once __DIR__ . '/../src/Ticket.php';


$user = new User(1, "Alice", "alice@test.com");

$technician = new Technician(
    2,
    "Karim",
    "karim@test.com",
    "Réseau"
);

$ticket = new Ticket(
    1,
    "Problème ordinateur",
    "L'ordinateur ne démarre plus.",
    "haute",
    "ouvert",
    $user
);

$ticket->assignTo($technician);


$comment1 = new Comment(1, "Demande reçue.", $user);
$comment2 = new Comment(2, "Je vais vérifier le problème.", $technician);


$ticket->addComment($comment1);
$ticket->addComment($comment2);


$ticket->display();

echo "Créateur : " . $ticket->getCreator()->getName() . "\n";

echo "Technicien : " .
    $ticket->getAssignedTechnician()->getName() . "\n";

echo "Commentaires : \n";

foreach ($ticket->getComments() as $comment) {
    echo "- " . $comment->getContent() . "\n";
}
