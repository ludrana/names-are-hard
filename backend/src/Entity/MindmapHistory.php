<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\MindmapHistoryRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MindmapHistoryRepository::class)]
class MindmapHistory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private UserMindmap $mindmap;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private User $author;

    #[ORM\Column(type: Types::JSON, nullable: true, options: ['jsonb' => true])]
    private ?array $nodes = null;

    #[ORM\Column(type: Types::JSON, nullable: true, options: ['jsonb' => true])]
    private ?array $edges = null;

    #[ORM\Column]
    private \DateTimeImmutable $entryDate;

    public function __construct()
    {
        $this->entryDate = new \DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getMindmap(): UserMindmap
    {
        return $this->mindmap;
    }

    public function setMindmap(UserMindmap $mindmap): static
    {
        $this->mindmap = $mindmap;

        return $this;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function setAuthor(User $author): static
    {
        $this->author = $author;

        return $this;
    }

    public function getNodes(): ?array
    {
        return $this->nodes;
    }

    public function setNodes(?array $nodes): static
    {
        $this->nodes = $nodes;

        return $this;
    }

    public function getEdges(): ?array
    {
        return $this->edges;
    }

    public function setEdges(?array $edges): static
    {
        $this->edges = $edges;

        return $this;
    }

    public function getEntryDate(): \DateTimeImmutable
    {
        return $this->entryDate;
    }

    public function setEntryDate(\DateTimeImmutable $entryDate): static
    {
        $this->entryDate = $entryDate;

        return $this;
    }
}
