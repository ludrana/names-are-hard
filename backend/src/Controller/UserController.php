<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\EditUserDto;
use App\Dto\LoginDto;
use App\Dto\SignUpDto;
use App\Entity\User;
use App\Repository\UserRepository;
use App\Utils\GmailMatcher;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

class UserController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface      $entityManager,
        private readonly UserRepository              $userRepository,
        private readonly UserPasswordHasherInterface $hasher,
        private readonly Security                    $security
    )
    {
    }

    #[Route('/api/login', name: 'login', methods: ['POST'], format: 'json')]
    public function loginAction(#[MapRequestPayload] LoginDto $dto): JsonResponse
    {
        $user = $this->userRepository->findOneByEmail($dto->email);
        if ($user === null || !$this->hasher->isPasswordValid($user, $dto->password)) {
            return $this->json(['message' => 'Wrong email or password'], status: Response::HTTP_UNAUTHORIZED);
        }

        $this->security->login($user);

        return $this->json(['message' => 'Login successful.', 'user' => $user]);
    }

    #[Route('api//sign-up', name: 'sign_up', methods: ['POST'], format: 'json')]
    public function signUpAction(#[MapRequestPayload] SignUpDto $dto): JsonResponse
    {
        $user = new User(new GmailMatcher())->assign($dto, $this->hasher);
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        $this->security->login($user);

        return $this->json(['message' => 'User created.', 'user' => $user], status: Response::HTTP_CREATED);
    }

    #[Route('api/user', name: 'edit_user', methods: ['POST'], format: 'json')]
    public function editUser(#[CurrentUser] User $user, #[MapRequestPayload] EditUserDto $dto): JsonResponse
    {
        $user->setUsername($dto->username);
        $this->entityManager->flush();

        return $this->json(['user' => $user]);
    }
}
