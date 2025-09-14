<?php

declare(strict_types=1);

namespace App\Controller;

use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Attribute\Route;

class GoogleController extends AbstractController
{
    public function __construct(private readonly ClientRegistry $registry)
    {
    }

    #[Route('api/connect/google', name: 'connect_google', methods: ['GET'])]
    public function connectAction(): RedirectResponse
    {
        return $this->registry
            ->getClient('google')
            ->redirect(['email', 'profile']);
    }

    #[Route('api/login/check-google', name: 'connect_google_check', methods: ['GET'])]
    public function connectCheckAction(): void
    {
    }
}
