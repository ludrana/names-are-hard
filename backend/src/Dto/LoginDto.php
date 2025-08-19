<?php

declare(strict_types=1);

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

readonly class LoginDto
{
    #[Assert\NotBlank]
    #[Assert\Email]
    public string $email;

    public function __construct(
        string $email,
        #[Assert\Length(min: 5)]
        #[\SensitiveParameter]
        public string $password,
    )
    {
        $this->email = trim($email);
    }
}
