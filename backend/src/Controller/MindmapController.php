<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\MindmapDto;
use App\Entity\MindmapHistory;
use App\Entity\User;
use App\Entity\UserMindmap;
use App\Repository\MindmapHistoryRepository;
use App\Repository\UserMindmapRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

class MindmapController extends AbstractController
{
    public function __construct(
        private readonly UserMindmapRepository  $repository,
        private readonly MindmapHistoryRepository $mindmapHistoryRepository,
        private readonly EntityManagerInterface $entityManager
    )
    {
    }

    #[Route('/dashboard', name: 'dashboard', methods: ['GET'], format: 'json')]
    public function getUserMindmaps(
        #[CurrentUser] User       $user,
        #[MapQueryParameter] bool $authoredOnly = false,
        #[MapQueryParameter] bool $sharedOnly = false
    ): JsonResponse
    {
        return $this->json(
            [
                'user' => $user,
                'maps' => $this->repository->findAllFiltered($user, $sharedOnly, $authoredOnly),
            ]
        );
    }

    #[Route('/map', name: 'create_map', methods: ['POST'], format: 'json')]
    public function create(#[CurrentUser] User $user, #[MapRequestPayload] MindmapDto $dto): JsonResponse
    {
        $map = new UserMindmap()
            ->setCreator($user)
            ->setName($dto->name);
        $this->entityManager->persist($map);
        $this->entityManager->flush();

        return $this->json(['map' => $map]);
    }

    #[Route('/map/{id}', name: 'get_map', methods: ['GET'], format: 'json')]
    public function getMap(#[CurrentUser] User $user, UserMindmap $mindmap): JsonResponse
    {
        $curr = $this->mindmapHistoryRepository->findOneBy(
            ['mindmap' => $mindmap],
            ['entryDate' => 'DESC']
        );

        return $this->json(['user' => $user, 'map' => $mindmap, 'graph' => $curr?->getData() ?? '']);
    }

    #[Route('/map/{id}', name: 'save_map', methods: ['POST'], format: 'json')]
    public function saveMap(#[CurrentUser] User $user, UserMindmap $mindmap, Request $request): JsonResponse
    {
        $json = $request->getContent();

        $history = new MindmapHistory()
            ->setMindmap($mindmap)
            ->setEntryDate(new \DateTimeImmutable())
            ->setData($json)
            ->setAuthor($user);

        $this->entityManager->persist($history);
        $this->entityManager->flush();

        return $this->json(['map' => $mindmap]);
    }
}
