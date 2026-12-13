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

$priorityLabels = [
    'low' => 'Basse',
    'normal' => 'Normale',
    'high' => 'Haute',
    'urgent' => 'Urgente'
];

$priorityColors = [
    'low' => 'secondary',
    'normal' => 'primary',
    'high' => 'warning',
    'urgent' => 'danger'
];

$statusLabels = [
    'open' => 'Ouvert',
    'in_progress' => 'En cours',
    'waiting' => 'En attente',
    'closed' => 'Fermé'
];

$statusColors = [
    'open' => 'success',
    'in_progress' => 'primary',
    'waiting' => 'warning',
    'closed' => 'secondary'
];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail du ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Helpdesk</a>
        <a class="btn btn-outline-light btn-sm" href="logout.php">Se déconnecter</a>
    </div>
</nav>

<main class="container py-4">

    <h1 class="mb-4">Détail du ticket</h1>

    <div class="card">
        <div class="card-body">

            <p><strong>Identifiant :</strong> <?= (int) $ticket['id'] ?></p>

            <h2 class="h4">
                <?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?>
            </h2>

            <p>
                <strong>Description :</strong><br>
                <?= htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Priorité :</strong>
                <span class="badge text-bg-<?= $priorityColors[$ticket['priority']] ?? 'secondary' ?>">
                    <?= $priorityLabels[$ticket['priority']] ?? 'Inconnue' ?>
                </span>
            </p>

            <p>
                <strong>Statut :</strong>
                <span class="badge text-bg-<?= $statusColors[$ticket['status']] ?? 'secondary' ?>">
                    <?= $statusLabels[$ticket['status']] ?? 'Inconnu' ?>
                </span>
            </p>

            <a href="index.php" class="btn btn-primary">
                Retour à la liste
            </a>

        </div>
    </div>

</main>

</body>
</html>