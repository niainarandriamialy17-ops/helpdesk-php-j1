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

    public function show(int $id): Ticket
    {
        return $this->ticketService->getTicket($id);
    }

    public function store(string $title, string $description, User $user): Ticket
    {
        return $this->ticketService->createTicket($title, $description, $user);
    }

    public function close(int $id): Ticket
    {
        $this->ticketService->closeTicket($id);

        return $this->ticketService->getTicket($id);
    }
}
