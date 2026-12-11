<?php

namespace App\Services;
use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;
use App\Exceptions\TicketNotFoundException;

class TicketService
{
    private TicketRepositoryInterface $repository;

    public function __construct(TicketRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function createTicket(string $title, string $description, User $user): Ticket
    {
        if (trim($title) === '') {
            throw new \InvalidArgumentException("Le titre est obligatoire.");
        }

        if (trim($description) === '') {
            throw new \InvalidArgumentException("La description est obligatoire.");
        }

        $tickets = $this->repository->findAll();
        $id = empty($tickets) ? 1 : max(array_keys($tickets)) + 1;

        $ticket = new Ticket($id, $title, $description, "normale", "ouvert", $user);

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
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

    public function closeTicket(int $id): void
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === "ferme") {
            throw new \InvalidArgumentException("Ce ticket est déjà fermé.");
        }

        $ticket->close();
        $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): void
    {
        if (!$this->repository->delete($id)) {
            throw new TicketNotFoundException("Impossible de supprimer : ticket introuvable.");
        }
    }
}