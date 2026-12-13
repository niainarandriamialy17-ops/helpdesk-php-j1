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

    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    public function show(int $id): array
    {
        return $this->ticketService->getTicket($id);
    }
    
    public function store(Ticket $ticket): int
    {
        return $this->ticketService->createTicket($ticket);
    }

   public function changeStatus(int $id, string $status): array
    {
        $this->ticketService->changeStatus($id, $status);

        return $this->ticketService->getTicket($id);
    }
}
