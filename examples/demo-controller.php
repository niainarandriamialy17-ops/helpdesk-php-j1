
<?php

use App\Entities\User;
use App\Controllers\TicketController;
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
require_once __DIR__ . '/../src/Controllers/TicketController.php';

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

$user = new User(1, "Alice", "alice@test.com");

$ticket1 = $controller->store(
    "Écran noir au démarrage",
    "L'écran reste noir au démarrage.",
    $user
);

$ticket2 = $controller->store(
    "Problème de messagerie",
    "La messagerie ne fonctionne plus.",
    $user
);

var_dump($controller->index());

var_dump($controller->show($ticket1->getId()));

try {
    $controller->show(99);
} catch (TicketNotFoundException $e) {
    echo $e->getMessage() . "\n";
}

$controller->close($ticket1->getId());

var_dump($controller->index());

var_dump($controller->show($ticket1->getId())->getStatus());

try {
    $controller->close($ticket1->getId());
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}
