<?php
namespace App\Controller;

use App\Entity\Room;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DesignController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/api/designs/{roomId}', name: 'api_designs', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function getDesigns(int $roomId): JsonResponse
    {
        $room = $this->entityManager->getRepository(Room::class)->find($roomId);
        if (!$room || $room->getUser() !== $this->getUser()) {
            return new JsonResponse(['error' => 'Room not found or unauthorized'], 404);
        }

        $designs = $this->entityManager->getRepository(Design::class)->findBy(['room' => $room]);
        return new JsonResponse($designs);
    }
}
