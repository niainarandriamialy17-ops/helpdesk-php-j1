<?php

namespace App\Services;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Exceptions\TicketNotFoundException;

class TicketService
{
    private TicketRepository $repository;

    public function __construct(TicketRepository $repository)
    {
        $this->repository = $repository;
    }

    public function createTicket(Ticket $ticket): int
    {
    if (trim($ticket->getTitle()) === '') {
        throw new \InvalidArgumentException("Le titre est obligatoire.");
    }

    if (strlen(trim($ticket->getDescription())) < 10) {
        throw new \InvalidArgumentException("La description est trop courte.");
    }

    $priorities = ['low', 'normal', 'high', 'urgent'];

    if (!in_array($ticket->getPriority(), $priorities, true)) {
        throw new \InvalidArgumentException("Priorité invalide.");
    }
    
    if (!$this->repository->userExists($ticket->getCreator()->getId())) {
        throw new \InvalidArgumentException("L'utilisateur n'existe pas.");
    }
    if ($ticket->getStatus() !== 'open') {
        throw new \InvalidArgumentException("Un nouveau ticket doit avoir le statut open.");
    }
        return $this->repository->create($ticket);
    }
    public function getTicketForUser(int $id, int $userId, string $role): array
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new TicketNotFoundException("Ticket introuvable.");
        }

        if ($role !== 'admin' && (int) $ticket['user_id'] !== $userId) {
            throw new \RuntimeException("Accès interdit à ce ticket.");
        }

        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }
    public function getTicketsForUser(int $userId, string $role): array
    {
        if ($role === 'admin') {
            return $this->repository->findAll();
        }

        if ($role === 'user') {
            return $this->repository->findByUserId($userId);
        }

            return [];
    }

    public function changeStatus(int $id, string $status, int $userId, string $role): bool
    {
        $ticket = $this->getTicketForUser($id, $userId, $role);
        if ($role !== 'admin') {
            throw new \RuntimeException("Action non autorisée.");
        }

        $allowedStatuses = ['open', 'in_progress', 'waiting', 'closed'];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new \InvalidArgumentException("Statut invalide.");
        }

        if ($ticket['status'] === $status) {
            throw new \InvalidArgumentException("Le ticket possède déjà ce statut.");
        }

        return $this->repository->updateStatus($id, $status);
    }
}