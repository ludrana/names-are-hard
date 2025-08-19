<?php

declare(strict_types=1);

namespace App\Entity;

use App\Dto\SignUpDto;
use App\Repository\UserRepository;
use App\Utils\GmailMatcher;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use League\OAuth2\Client\Provider\GoogleUser;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Ignore;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::BIGINT)]
    private readonly int $id;

    #[ORM\Column(type: Types::TEXT)]
    private string $username;

    #[ORM\Column(type: Types::TEXT)]
    private string $email;

    #[Ignore]
    #[ORM\Column(type: Types::TEXT)]
    private string $normalizedEmail;

    #[Ignore]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $google = null;

    /**
     * @var list<string> The user roles
     */
    #[Ignore]
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string|null The hashed password
     */
    #[Ignore]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $password = null;

    public function __construct(
        #[Ignore]
        private readonly GmailMatcher $normalizer
    )
    {
    }

    public function assign(SignUpDto $dto, UserPasswordHasherInterface $hasher): User
    {
        $this->email = $dto->email;
        $this->username = $dto->username;
        $this->setNormalizedEmail($dto->email);
        $this->password = $hasher->hashPassword($this, $dto->password);

        return $this;
    }

    /**
     * @param GoogleUser $googleUser
     * @return User
     */
    public function assignGoogle(GoogleUser $googleUser): User
    {
        $this->setEmail($googleUser->getEmail());
        $this->setUsername($googleUser->getName());
        $this->setNormalizedEmail($googleUser->getEmail());

        return $this;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getNormalizedEmail(): string
    {
        return $this->normalizedEmail;
    }

    public function setNormalizedEmail(string $email): static
    {
        $this->normalizedEmail = $this->normalizer->normalizeIfGmail($email);

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
    }

    public function getGoogle(): ?string
    {
        return $this->google;
    }

    public function setGoogle(?string $google): static
    {
        $this->google = $google;

        return $this;
    }
}
