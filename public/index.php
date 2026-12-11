
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\User;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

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

echo "Liste des tickets :\n";
var_dump($controller->index());

echo "Premier ticket :\n";
var_dump($controller->show($ticket1->getId()));

$controller->close($ticket1->getId());

echo "Liste après fermeture :\n";
var_dump($controller->index());

echo "Statut du premier ticket :\n";
var_dump($controller->show($ticket1->getId())->getStatus());

try {
    $controller->close($ticket1->getId());
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}
