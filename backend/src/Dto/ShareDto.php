<?php

declare(strict_types=1);

namespace App\Dto;

use App\Entity\MindmapShare;
use Symfony\Component\Validator\Constraints as Assert;

class ShareDto
{
    #[Assert\NotBlank]
    #[Assert\Email]
    public string $email;

    public function __construct(
        string     $email,
        #[Assert\NotBlank]
        #[Assert\Choice([MindmapShare::PERM_READ, MindmapShare::PERM_READ_WRITE])]
        public int $permission
    )
    {
        $this->email = trim($email);
    }
}
