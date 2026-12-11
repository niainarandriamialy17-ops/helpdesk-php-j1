
<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';

use App\Entities\User;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

$repository = new InMemoryTicketRepository();

$user = new User(1, "Alice", "alice@test.com");

$ticket1 = new Ticket(1, "Ordinateur ne démarre plus", "L'ordinateur ne démarre pas.", "haute", "ouvert", $user);
$ticket2 = new Ticket(2, "Problème de connexion réseau", "Internet ne fonctionne pas.", "normale", "ouvert", $user);
$ticket3 = new Ticket(3, "Installation d'un logiciel", "Installer un logiciel.", "basse", "en_cours", $user);

$repository->save($ticket1);
var_dump($repository->findById(1));

$repository->save($ticket2);
$repository->save($ticket3);

var_dump(count($repository->findAll()));

var_dump($repository->findById(99));

var_dump($repository->delete(2));

var_dump($repository->findAll());

var_dump($repository->delete(99));
