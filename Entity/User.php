<?php

class User
{
    private int $id;
    private string $username;
    private string $passwordHash;

    public function __construct(string $username, string $passwordHash, ?int $id = null)
    {
        $this->username = $username;
        $this->passwordHash = $passwordHash;
        if ($id !== null) {
            $this->id = $id;
        }
    }

    public function getId(): ?int
    {
        return $this->id ?? null;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function verifyPassword(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->passwordHash);
    }
}
