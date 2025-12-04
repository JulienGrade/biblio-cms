<?php

class Article
{
    private int $id;
    private string $titre;
    private string $contenu;

    public function __construct(string $titre, string $contenu, ?int $id = null)
    {
        $this->titre = $titre;
        $this->contenu = $contenu;
        if ($id !== null) {
            $this->id = $id;
        }
    }

    public function getId(): ?int
    {
        return $this->id ?? null;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getContenu(): string
    {
        return $this->contenu;
    }
}
