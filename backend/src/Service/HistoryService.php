<?php

namespace App\Service;

use App\Entity\Future;
use App\Entity\FutureChangedFields;
use App\Entity\History;
use App\Entity\HistoryChangedFields;
use App\Entity\Staff;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class HistoryService
{
    private EntityManagerInterface $entityManager;
    private LoggerInterface $logger;

    public function __construct(
        EntityManagerInterface $entityManager,
        LoggerInterface $logger,
    ) {
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    public function collectTimeline(int $staffId): array
    {
        $staffRepository = $this->entityManager->getRepository(Staff::class);
        $historyRepository = $this->entityManager->getRepository(
            History::class,
        );
        $historyChangedFieldsRepository = $this->entityManager->getRepository(
            HistoryChangedFields::class,
        );

        $futureRepository = $this->entityManager->getRepository(Future::class);
        $futureChangedFieldsRepository = $this->entityManager->getRepository(
            FutureChangedFields::class,
        );
        $staff = $staffRepository->findOneBy(["staffId" => $staffId]);
        $histories = $historyRepository->findBy(
            ["staffId" => $staffId],
            ["validFrom" => "ASC"],
        );
        if (count($histories) === 0) {
            $this->logger->warning("No history found for staff ID: $staffId");

            return [
                $this->buildTimelineEntry(
                    $staff->getStartDate(),
                    $staff->getWeeklyHours(),
                    "N/A",
                ),
            ];
        }

        $historyIds = array_map(fn($history) => $history->getId(), $histories);
        $historyChangedFields = $historyChangedFieldsRepository->findBy([
            "fieldName" => "weeklyHours",
            "historyId" => $historyIds,
        ]);

        $future = $futureRepository->findBy([
            "staffId" => $staffId,
            "changed" => false,
        ]);
        $futureIds = array_map(fn($future) => $future->getId(), $future);
        $futureChangedFields = $futureChangedFieldsRepository->findBy([
            "fieldName" => "weeklyHours",
            "futureId" => $futureIds,
        ]);

        $timeline = [];
        // get Entry with starting weeklyHours
        $firstHistory = $histories[0];
        $timeline[] = $this->buildTimelineEntry(
            $staff->getStartDate(),
            array_find(
                $historyChangedFields,
                fn($changedField) => $changedField->getHistoryId() ===
                    $firstHistory->getId(),
            )->getOldValue(),
            $firstHistory->getChangeName(),
        );

        foreach ($histories as $item) {
            $timeline[] = $this->buildTimelineEntry(
                $item->getValidFrom(),
                array_find(
                    $historyChangedFields,
                    fn($changedField) => $changedField->getHistoryId() ===
                        $item->getId(),
                )->getNewValue(),
                $item->getChangeName(),
            );
        }

        foreach ($future as $item) {
            $timeline[] = $this->buildTimelineEntry(
                $item->getValidFrom(),
                array_find(
                    $futureChangedFields,
                    fn($changedField) => $changedField->getFutureId() ===
                        $item->getId(),
                )->getNewValue(),
                $item->getChangeName(),
            );
        }
        usort($timeline, fn($a, $b) => $a["validFrom"] <=> $b["validFrom"]);

        return $timeline;
    }

    private function buildTimelineEntry(
        ?DateTime $validFrom,
        ?int $weeklyHours,
        ?string $changeName,
    ): array {
        return [
            "validFrom" => $validFrom,
            "weeklyHours" => $weeklyHours,
            "changeName" => $changeName,
        ];
    }
}
