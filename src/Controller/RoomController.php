<?php
namespace App\Controller;

use App\Entity\Room;
use App\Service\AzureBlobService;
use App\Service\AIAnalysisService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class RoomController extends AbstractController
{
    private $azureBlobService;
    private $aiAnalysisService;
    private $entityManager;

    public function __construct(AzureBlobService $azureBlobService, AIAnalysisService $aiAnalysisService, EntityManagerInterface $entityManager)
    {
        $this->azureBlobService = $azureBlobService;
        $this->aiAnalysisService = $aiAnalysisService;
        $this->entityManager = $entityManager;
    }

    #[Route('/api/analyze-room', name: 'api_analyze_room', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function analyzeRoom(Request $request): JsonResponse
    {
        $file = $request->files->get('photo');
        $dimensions = json_decode($request->get('dimensions'), true);

        if (!$file || !$dimensions) {
            return new JsonResponse(['error' => 'Missing photo or dimensions'], 400);
        }

        // Upload photo to Azure Blob Storage
        $photoUrl = $this->azureBlobService->uploadFile($file, 'rooms');

        // Save room to database
        $room = new Room();
        $room->setUser($this->getUser());
        $room->setPhotoUrl($photoUrl);
        $room->setDimensions($dimensions);
        $this->entityManager->persist($room);
        $this->entityManager->flush();

        // Call AI service
        $designs = $this->aiAnalysisService->analyzeRoom($photoUrl, $dimensions);

        return new JsonResponse(['roomId' => $room->getId(), 'designs' => $designs]);
    }
}
