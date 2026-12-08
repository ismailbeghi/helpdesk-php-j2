<?php
declare(strict_types=1);

abstract class User
{
    public function __construct(
        private int $id,
        private string $name,
        private string $email
    ) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getDisplayName(): string { return "{$this->name} ({$this->getRole()})"; }

    abstract public function getRole(): string;
}