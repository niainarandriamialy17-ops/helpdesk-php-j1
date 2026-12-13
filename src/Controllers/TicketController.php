<?php

namespace App\Controllers;

use App\Services\TicketService;
use App\Entities\Ticket;
use App\Entities\User;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }

    public function index(int $userId, string $role): array
    {
        return $this->ticketService->getTicketsForUser($userId, $role);
    }

    public function show(int $id, int $userId, string $role): array
{
        return $this->ticketService->getTicketForUser($id, $userId, $role);
    }

    public function store(Ticket $ticket): int
    {
        return $this->ticketService->createTicket($ticket);
    }

  public function changeStatus(int $id, string $status, int $userId, string $role): array
    {
        $this->ticketService->changeStatus($id, $status, $userId, $role);

        return $this->ticketService->getTicketForUser($id, $userId, $role);
    }
}
