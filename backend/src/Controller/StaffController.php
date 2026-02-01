<?php

namespace App\Controller;

use App\Entity\Staff;
use App\Service\StaffService;
use App\Repository\StaffRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class StaffController extends AbstractController
{
    #[Route("/staff", name: "app_staff")]
    public function getStaff(
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
    ): JsonResponse {
        $result = new StaffService($entityManager, $logger)->getStaff();

        return $this->json($result);
    }
}
