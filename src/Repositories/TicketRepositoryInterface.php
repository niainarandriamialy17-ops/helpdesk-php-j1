<?php

namespace App\Repositories;

use App\Entities\Ticket;

interface TicketRepositoryInterface
{
    public function save(Ticket $ticket): Ticket;

    public function findById(int $id): ?Ticket;

    public function FindAll(): array;

    public function delete(int $id): bool;
}