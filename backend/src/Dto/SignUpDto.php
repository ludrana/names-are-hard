<?php

declare(strict_types=1);

namespace App\Dto;

use App\Validator\UniqueNormalizedEmail;
use Symfony\Component\Validator\Constraints as Assert;

readonly class SignUpDto
{
    #[Assert\NotBlank]
    #[Assert\Email]
    #[UniqueNormalizedEmail]
    public string $email;

    #[Assert\NotBlank]
    public string $username;

    public function __construct(
        string $email,
        string $username,
        #[Assert\Length(min: 5)]
        #[\SensitiveParameter]
        public string $password,
    )
    {
        $this->email = trim($email);
        $this->username = trim($username);
    }
}
