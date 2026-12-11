
<?php

use App\Entities\User;
use App\Services\TicketService;
use App\Repositories\InMemoryTicketRepository;
use App\Exceptions\TicketNotFoundException;

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Exceptions/TicketNotFoundException.php';
require_once __DIR__ . '/../src/Services/TicketService.php';

$repository = new InMemoryTicketRepository();
$ticketService = new TicketService($repository);

$user = new User(1, "Alice", "alice@test.com");

$ticket = $ticketService->createTicket(
    "Ordinateur en panne",
    "Le poste ne démarre plus.",
    $user
);

var_dump($ticketService->getTicket($ticket->getId()));

try {
    $ticketService->createTicket("", "Description du problème.", $user);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

$ticketService->closeTicket($ticket->getId());

var_dump($ticketService->getTicket($ticket->getId())->getStatus());

try {
    $ticketService->closeTicket($ticket->getId());
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    $ticketService->getTicket(99);
} catch (TicketNotFoundException $e) {
    echo $e->getMessage() . "\n";
}
var_dump(count($ticketService->getAllTickets()));

$ticketService->deleteTicket($ticket->getId());

var_dump($ticketService->getAllTickets());