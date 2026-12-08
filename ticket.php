<?php
declare(strict_types=1);

class Ticket implements NotifiableInterface
{
    private ?Technician $technician = null;
    /** @var Comment[] */
    private array $comments = [];
    private string $status = 'ouvert';

    public function __construct(
        private int $id,
        private string $title,
        private string $description,
        private User $creator
    ) {}

    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getStatus(): string { return $this->status; }
    public function getCreator(): User { return $this->creator; }

    public function assignTo(Technician $technician): void { $this->technician = $technician; }
    public function getAssignedTechnician(): ?Technician { return $this->technician; }
    public function unassign(): void { $this->technician = null; }

    public function addComment(Comment $comment): void
    {
        if ($comment->getTicketId() !== $this->id) {
            throw new InvalidArgumentException('Ce commentaire concerne un autre ticket.');
        }
        $this->comments[] = $comment;
    }

    /** @return Comment[] */
    public function getComments(): array { return $this->comments; }

    public function getNotificationMessage(): string
    {
        return "Le ticket #{$this->id} \"{$this->title}\" est actuellement {$this->status}.";
    }
}