
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\User;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Services\TicketService;

$user = new User(1, "Test Utilisateur", "test@example.com");

$repository = new TicketRepository();
$service = new TicketService($repository);

$ticket = new Ticket(
    0,
    "Test du service",
    "Creation d'un ticket avec le service.",
    "normal",
    "open",
    $user
);

$id = $service->createTicket($ticket);

echo "Creation valide : OK. ID : " . $id;

$foundTicket = $service->getTicket($id);

echo "\nTicket retrouve en base : " . $foundTicket['title'];

$service->changeStatus($id, "in_progress");

$updatedTicket = $service->getTicket($id);

echo "\nNouveau statut : " . $updatedTicket['status'];

try {
    $emptyTicket = new Ticket(0, " ", "Description suffisamment longue.", "normal", "open", $user);
    $service->createTicket($emptyTicket);
} catch (InvalidArgumentException $e) {
    echo "\nTitre vide : refuse (OK)";
}

try {
    $shortTicket = new Ticket(0, "Test court", "Court", "normal", "open", $user);
    $service->createTicket($shortTicket);
} catch (InvalidArgumentException $e) {
    echo "\nDescription courte : refusee (OK)";
}

try {
    $invalidTicket = new Ticket(0, "Test priorite", "Description suffisamment longue.", "medium", "open", $user);
    $service->createTicket($invalidTicket);
} catch (InvalidArgumentException $e) {
    echo "\nPriorite inconnue : refusee (OK)";
}

$repository->delete($id);
echo "\nTicket de test supprime.";
try {
    $unknownUser = new User(9999, "Inconnu", "inconnu@test.com");
    $invalidUserTicket = new Ticket(
        0,
        "Test utilisateur",
        "Description suffisamment longue.",
        "normal",
        "open",
        $unknownUser
    );
    $service->createTicket($invalidUserTicket);
} catch (InvalidArgumentException $e) {
    echo "\nUtilisateur inexistant : refuse (OK)";
}

try {
    $invalidStatusTicket = new Ticket(
        0,
        "Test statut",
        "Description suffisamment longue.",
        "normal",
        "closed",
        $user
    );
    $service->createTicket($invalidStatusTicket);
} catch (InvalidArgumentException $e) {
    echo "\nStatut initial incorrect : refuse (OK)";
}
