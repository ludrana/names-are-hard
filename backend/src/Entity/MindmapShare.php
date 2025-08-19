<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\MindmapShareRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MindmapShareRepository::class)]
class MindmapShare
{
    const int PERM_READ = 1;
    const int PERM_READ_WRITE = 2;
    const int STATUS_PENDING = 1;
    const int STATUS_OK = 2;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private UserMindmap $mindmap;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private User $usr;

    #[ORM\Column]
    private int $permission;

    #[ORM\Column]
    private int $status;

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

    public function getUser(): User
    {
        return $this->usr;
    }

    public function setUser(User $user): static
    {
        $this->usr = $user;

        return $this;
    }

    public function getPermission(): int
    {
        return $this->permission;
    }

    public function setPermission(int $permission): static
    {
        $this->permission = $permission;

        return $this;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function setStatus(int $status): static
    {
        $this->status = $status;

        return $this;
    }
}
