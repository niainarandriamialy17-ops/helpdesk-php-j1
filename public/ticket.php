<?php

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\TicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$repository = new TicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    http_response_code(400);
    exit('Identifiant de ticket invalide.');
}

try {
    $ticket = $controller->show(
        $id,
        (int) $_SESSION['user']['id'],
        $_SESSION['user']['role']
    );
} catch (\App\Exceptions\TicketNotFoundException $e) {
    http_response_code(404);
    exit('Ticket introuvable.');
} catch (\RuntimeException $e) {
    http_response_code(403);
    exit('Accès interdit à ce ticket.');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail du ticket</title>
</head>
<body>

<h1>Détail du ticket</h1>

<p>ID : <?= (int) $ticket['id'] ?></p>

<p>Titre :
    <?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?>
</p>

<p>Description :
    <?= htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8') ?>
</p>

<p>Priorité :
    <?= htmlspecialchars($ticket['priority'], ENT_QUOTES, 'UTF-8') ?>
</p>

<p>Statut :
    <?= htmlspecialchars($ticket['status'], ENT_QUOTES, 'UTF-8') ?>
</p>

<p>
    <a href="index.php">Retour à la liste</a>
</p>

</body>
</html>