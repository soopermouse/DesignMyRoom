<?php
namespace App\Controller;

use App\Entity\Supplier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class SupplierController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/api/suppliers/register', name: 'api_suppliers_register', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (!$data['businessName'] || !$data['contact'] || !$data['location']) {
            return new JsonResponse(['error' => 'Missing required fields'], 400);
        }

        $supplier = new Supplier();
        $supplier->setBusinessName($data['businessName']);
        $supplier->setContact($data['contact']);
        $supplier->setLocation($data['location']);
        $this->entityManager->persist($supplier);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Supplier registered successfully', 'supplierId' => $supplier->getId()]);
    }
}
