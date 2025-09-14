<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\ShareDto;
use App\Entity\MindmapShare;
use App\Entity\User;
use App\Entity\UserMindmap;
use App\Repository\MindmapShareRepository;
use App\Repository\UserRepository;
use App\Utils\Message\ShareInviteMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

class SharingController extends AbstractController
{
    public function __construct(
        private readonly MindmapShareRepository $mindmapShareRepository,
        private readonly UserRepository         $userRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly TransportInterface     $mailer,
    )
    {
    }

    #[Route('api/map/{id}/share-list', name: 'map_share_list', requirements: ['id' => '\d+'], methods: ['GET'], format: 'json')]
    public function getList(UserMindmap $mindmap): JsonResponse
    {
        return $this->json(
            [
                'shared' => $this->mindmapShareRepository->findBy(['mindmap' => $mindmap]),
                'owner' => $mindmap->getCreator()
            ]
        );
    }

    #[Route('api/map/{id}/share', name: 'map_share', requirements: ['id' => '\d+'], methods: ['POST'], format: 'json')]
    public function share(UserMindmap $mindmap, #[CurrentUser] User $inviter, #[MapRequestPayload] ShareDto $shareDto): JsonResponse
    {
        $recipient = $this->userRepository->findOneByEmail($shareDto->email);

        if ($recipient === null) {
            return $this->json(['message' => 'User not found'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $shareEntry = new MindmapShare()
            ->setMindmap($mindmap)
            ->setUser($recipient)
            ->setPermission($shareDto->permission)
            ->setStatus(MindmapShare::STATUS_PENDING);
        $this->entityManager->persist($shareEntry);
        $this->entityManager->flush();

        $this->mailer->send(new ShareInviteMessage($inviter, $recipient, $mindmap, $shareEntry)->getEmail());
        return $this->json($shareEntry);
    }

    #[Route('api/map/share/{id}', name: 'map_share_accept', requirements: ['id' => '\d+'], methods: ['GET'], format: 'json')]
    public function acceptShare(#[CurrentUser] User $user, MindmapShare $share): RedirectResponse
    {
        $share->setStatus(MindmapShare::STATUS_OK);
        $this->entityManager->flush();

        return $this->redirect("https://localhost/editor/{$share->getMindmap()->getId()}");
    }

    #[Route('api/map/share/{id}', name: 'map_share_revoke', requirements: ['id' => '\d+'], methods: ['DELETE'], format: 'json')]
    public function revokeShare(#[CurrentUser] User $user, MindmapShare $share): JsonResponse
    {
        if ($share->getMindmap()->getCreator() !== $user) {
            return $this->json(['message' => 'Only owner can revoke invites'], Response::HTTP_FORBIDDEN);
        }

        $this->entityManager->remove($share);
        $this->entityManager->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
