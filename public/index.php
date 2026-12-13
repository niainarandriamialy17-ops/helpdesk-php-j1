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

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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

$user = new User(
    (int) $_SESSION['user']['id'],
    $_SESSION['user']['firstname'] . ' ' . $_SESSION['user']['lastname'],
    $_SESSION['user']['email']
);
$tickets = $controller->index(
    (int) $_SESSION['user']['id'],
    $_SESSION['user']['role']
);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Erreur CSRF : requête refusée.');
    }

    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $priority = $_POST['priority'] ?? 'normal';

    if (!is_string($title) || !is_string($description) || !is_string($priority)) {
        throw new InvalidArgumentException('Données invalides.');
    }

   try {
    $ticket = new Ticket(0, $title, $description, $priority, 'open', $user);
    $id = $controller->store($ticket);

    $message = "Ticket créé avec succès. ID : " . $id . " — Titre : " . $title;

    } catch (\InvalidArgumentException $e) {
    $message = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Helpdesk - Gestion des tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Helpdesk</a>
        <a class="btn btn-outline-light btn-sm" href="logout.php">Se déconnecter</a>
    </div>
</nav>

<main class="container py-4">

    <h1 class="mb-4">Gestion des tickets</h1>

    <?php if ($message !== ''): ?>
        <div class="alert alert-info" role="alert">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <section class="card mb-4">
        <div class="card-header">
            <h2 class="h5 mb-0">Créer un ticket</h2>
        </div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                <div class="mb-3">
                    <label for="title" class="form-label">Titre</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="priority" class="form-label">Priorité</label>
                    <select class="form-select" id="priority" name="priority">
                        <option value="low">Basse</option>
                        <option value="normal" selected>Normale</option>
                        <option value="high">Haute</option>
                        <option value="urgent">Urgente</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Créer le ticket</button>
            </form>
        </div>
    </section>

    <h2 class="h4 mb-3">Liste des tickets</h2>

    <?php if (empty($tickets)): ?>
        <div class="alert alert-secondary">Aucun ticket pour le moment.</div>
    <?php else: ?>

        <div class="row g-3">
            <?php foreach ($tickets as $ticket): ?>
                <?php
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

                $priorityLabels = [
                    'low' => 'Basse',
                    'normal' => 'Normale',
                    'high' => 'Haute',
                    'urgent' => 'Urgente'
                ];

                $statusColors = [
                    'open' => 'success',
                    'in_progress' => 'primary',
                    'waiting' => 'warning',
                    'closed' => 'secondary'
                ];
                ?>

                <div class="col-12 col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h5">
                                <?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p><?= htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8') ?></p>

                            <p>
                                Priorité :
                                <span class="badge text-bg-<?= $priorityColors[$ticket['priority']] ?? 'secondary' ?>">
                                    <?= $priorityLabels[$ticket['priority']] ?? 'Inconnue' ?>
                                </span>
                            </p>

                            <p>
                                Statut :
                                <span class="badge text-bg-<?= $statusColors[$ticket['status']] ?? 'secondary' ?>">
                                    <?= $statusLabels[$ticket['status']] ?? 'Inconnu' ?>
                                </span>
                            </p>

                            <a class="btn btn-outline-primary btn-sm"
                                href="ticket.php?id=<?= (int) $ticket['id'] ?>">
                                Voir le détail
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

</main>

</body>
</html>