<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use App\Service\HistoryService;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class HistoryController extends AbstractController
{
    #[Route("/history/{staffId}", name: "app_history")]
    public function index(
        int $staffId,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
    ): JsonResponse {
        $timeline = new HistoryService(
            $entityManager,
            $logger,
        )->collectTimeline($staffId);

        return $this->json($timeline);
    }
}
