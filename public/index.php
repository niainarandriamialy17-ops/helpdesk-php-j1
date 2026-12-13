<?php

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax'
]);

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\User;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$repository = new TicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

$user = new User(1, "Alice", "alice@test.com");

$ticket1 = new Ticket(
    0,
    "Écran noir au démarrage",
    "L'écran reste noir au démarrage.",
    "normal",
    "open",
    $user
);

$id = $controller->store($ticket1);

echo "Ticket créé avec succès. ID : " . $id . "\n";

echo "Liste des tickets :\n";
var_dump($controller->index());

echo "Premier ticket :\n";
var_dump($controller->show($id));

$controller->changeStatus($id, "closed");

echo "Ticket après changement de statut :\n";
var_dump($controller->show($id));
