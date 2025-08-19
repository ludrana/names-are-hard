<?php

declare(strict_types=1);

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class EditUserDto
{
    #[Assert\NotBlank]
    public string $username;

    public function __construct(string $username)
    {
        $this->username = trim($username);
    }
}
