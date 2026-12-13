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
    <title>Helpdesk - Tickets</title>
</head>
<body>

<h1>Créer un ticket</h1>

<?php if ($message !== ''): ?>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    <label for="title">Titre :</label>
    <input type="text" id="title" name="title" required>

    <br><br>

    <label for="description">Description :</label>
    <textarea id="description" name="description" required></textarea>

    <br><br>

    <label for="priority">Priorité :</label>
    <select id="priority" name="priority">
        <option value="low">Basse</option>
        <option value="normal" selected>Normale</option>
        <option value="high">Haute</option>
        <option value="urgent">Urgente</option>
    </select>

    <br><br>

    <button type="submit">Créer le ticket</button>
</form>
<h2>Liste des tickets</h2>

<?php if (empty($tickets)): ?>
    <p>Aucun ticket pour le moment.</p>
<?php else: ?>

    <?php foreach ($tickets as $ticket): ?>

        <div>
            <h3><?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?></h3>

            <p>Description :
                <?= htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>Priorité :
                <?= htmlspecialchars($ticket['priority'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>Statut :
                <?= htmlspecialchars($ticket['status'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>ID utilisateur :
                <?= htmlspecialchars((string) $ticket['user_id'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <a href="ticket.php?id=<?= (int) $ticket['id'] ?>">
                    Voir le détail
                </a>
            </p>
        </div>

        <hr>

    <?php endforeach; ?>

<?php endif; ?>

<p><a href="logout.php">Se déconnecter</a></p>

</body>
</html>