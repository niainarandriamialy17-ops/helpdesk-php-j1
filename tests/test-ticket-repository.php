<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\User;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;

$user = new User(
    1,
    "Test Utilisateur",
    "test@example.com"
);

$ticket = new Ticket(
    0,
    "Test du repository",
    "Creation du premier ticket avec PDO.",
    "normal",
    "open",
    $user
);

$repository = new TicketRepository();

$id = $repository->create($ticket);

echo "Ticket créé avec succès. ID : " . $id;
$foundTicket = $repository->findById($id);

if ($foundTicket !== null) {
    echo "\nTicket retrouvé : " . $foundTicket['title'];
} else {
    echo "\nTicket introuvable.";
}
$userTickets = $repository->findByUserId(1);

echo "\nNombre de tickets de l'utilisateur : " . count($userTickets);

$updatedTicket = new Ticket(
    $id,
    "Ticket modifie",
    "Description mise a jour.",
    "high",
    "open",
    $user
);

$repository->update($updatedTicket);

$checkTicket = $repository->findById($id);

echo "\nNouveau titre : " . $checkTicket['title'];
echo "\nNouvelle priorite : " . $checkTicket['priority'];

$repository->delete($id);

$deletedTicket = $repository->findById($id);

echo "\nSuppression : " . ($deletedTicket === null ? "reussie" : "echec");
$allTickets = $repository->findAll();

echo "\nNombre total de tickets : " . count($allTickets);
$unknownTicket = $repository->findById(999999);

echo "\nTicket inexistant : "
    . ($unknownTicket === null ? "non trouvé (OK)" : "erreur");