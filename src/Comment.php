<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Contract/NotifiableInterface.php';

class Comment implements NotifiableInterface
{
    private int $id;
    private int $ticketId;
    private string $content;
    private User $author;

    public function __construct(
        int $id,
        int $ticketId,
        string $content,
        User $author
    ) {
        $this->id = $id;
        $this->ticketId = $ticketId;
        $this->content = $content;
        $this->author = $author;
    }

    public function getId(): int
    {
        return $this->id;

    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }
    public function getNotificationMessage(): string
    {
        return "Un nouveau commentaire a ete ajoute au ticket #" . $this->ticketId . ".";
    }
}