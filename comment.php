<?php
declare(strict_types=1);

class Comment implements NotifiableInterface
{
    public function __construct(
        private int $ticketId,
        private User $author,
        private string $content
    ) {}

    public function getTicketId(): int { return $this->ticketId; }
    public function getAuthor(): User { return $this->author; }
    public function getContent(): string { return $this->content; }

    public function getNotificationMessage(): string
    {
        return "Un nouveau commentaire a été ajouté au ticket #{$this->ticketId}.";
    }
}