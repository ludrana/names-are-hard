<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\GraphDto;
use App\Dto\MindmapDto;
use App\Entity\MindmapHistory;
use App\Entity\User;
use App\Entity\UserMindmap;
use App\Repository\MindmapHistoryRepository;
use App\Repository\MindmapShareRepository;
use App\Repository\UserMindmapRepository;
use App\Service\MindmapSaveService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

class MindmapController extends AbstractController
{
    public function __construct(
        private readonly UserMindmapRepository    $repository,
        private readonly MindmapHistoryRepository $mindmapHistoryRepository,
        private readonly MindmapShareRepository $mindmapShareRepository,
        private readonly EntityManagerInterface   $entityManager
    )
    {
    }

    #[Route('api/dashboard', name: 'dashboard', methods: ['GET'], format: 'json')]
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

    #[Route('api/map', name: 'create_map', methods: ['POST'], format: 'json')]
    public function create(#[CurrentUser] User $user, #[MapRequestPayload] MindmapDto $dto): JsonResponse
    {
        $map = new UserMindmap()
            ->setCreator($user)
            ->setName($dto->name);
        $this->entityManager->persist($map);
        $this->entityManager->flush();

        return $this->json(['map' => $map]);
    }

    #[Route('api/map/{id}', name: 'get_map', methods: ['GET'], format: 'json')]
    public function getMap(#[CurrentUser] User $user, UserMindmap $mindmap): JsonResponse
    {
        $curr = $this->mindmapHistoryRepository->findOneBy(
            ['mindmap' => $mindmap],
            ['entryDate' => 'DESC']
        );
        $mercure = $this->renderBlockView(
            'mercure/hub.html.twig',
            'mercure',
            [
                'topic' => "https://localhost/map/{$mindmap->getId()}"
            ]
        );
        $mindmapShare = $this->mindmapShareRepository->findOneBy(
            ['mindmap' => $mindmap, 'usr' => $user],
        );

        return $this->json(
            [
                'user' => $user,
                'map' => $mindmap,
                'permission' => $mindmapShare?->getPermission(),
                'graph' => [
                    'nodes' => $curr?->getNodes() ?? [],
                    'edges' => $curr?->getEdges() ?? [],
                ],
                'mercure' => $mercure,
            ]
        );
    }

    #[Route('api/map/{id}/history', name: 'get_map_history', methods: ['GET'], format: 'json')]
    public function getMindmapHistory(UserMindmap $mindmap): JsonResponse
    {
        return $this->json($this->mindmapHistoryRepository->findBy(['mindmap' => $mindmap], ['entryDate' => 'DESC']));
    }

    /**
     * @throws \JsonException
     */
    #[Route('api/map/{id}', name: 'save_map', methods: ['POST'], format: 'json')]
    public function saveMap(
        #[CurrentUser] User           $user,
        UserMindmap                   $mindmap,
        #[MapRequestPayload] GraphDto $graphDto,
        MindmapSaveService            $saveService,
        HubInterface                  $hub,
        Request                       $request,
    ): JsonResponse
    {
        $history = $this->mindmapHistoryRepository->findOneBy(
            ['mindmap' => $mindmap],
            ['entryDate' => 'DESC']
        );
        $graph = $saveService->addGraphChanges($graphDto, $history?->getNodes(), $history?->getEdges());

        $history = new MindmapHistory()
            ->setMindmap($mindmap)
            ->setEntryDate(new \DateTimeImmutable())
            ->setNodes($graph->nodes)
            ->setEdges($graph->edges)
            ->setAuthor($user);

        $this->entityManager->persist($history);
        $this->entityManager->flush();

        $updateData = json_decode($request->getContent(), true, flags: JSON_THROW_ON_ERROR);
        $updateData['senderId'] = $user->getId();
        $update = new Update(
            "https://localhost/api/map/{$mindmap->getId()}",
            json_encode($updateData, JSON_THROW_ON_ERROR)
        );
        $hub->publish($update);

        return $this->json(['map' => $mindmap]);
    }
}
