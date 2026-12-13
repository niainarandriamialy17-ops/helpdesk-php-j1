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
    public function getTicket(int $id): array
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new TicketNotFoundException("Ticket introuvable.");
        }

        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function changeStatus(int $id, string $status): bool
    {
        $ticket = $this->getTicket($id);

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