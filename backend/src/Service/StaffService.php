<?php

namespace App\Service;

use App\Entity\Future;
use App\Entity\History;
use App\Entity\Staff;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

class StaffService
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

    public function getStaff(): array
    {
        $staffRepository = $this->entityManager->getRepository(Staff::class);
        $futureRepository = $this->entityManager->getRepository(Future::class);
        $result = $staffRepository->findAll();

        $updatedStaff = array_map(
            fn($staff) => $this->getCurrentData($staff),
            $result,
        );

        return $updatedStaff;
    }

    // is Staff->updateDate or the next Future->validFrom newer
    private function getCurrentData(Staff $staff): Staff
    {
        $futureRepository = $this->entityManager->getRepository(Future::class);
        $updateDate = $staff->getUpdateDate();
        $historyRepository = $this->entityManager->getRepository(
            History::class,
        );

        $history = $historyRepository->findOneBy(
            ["staffId" => $staff->getStaffId()],
            ["changeDate" => "ASC"],
        );

        if ($history && $history->getChangeDate() > $staff->getUpdateDate()) {
            $staff->setUpdateDate($history->getChangeDate());
        }

        $future = $futureRepository->findOneBy(
            ["staffId" => $staff->getStaffId(), "changed" => 0],
            ["validFrom" => "ASC"],
        );

        if ($future && $future->getValidFrom() > $staff->getUpdateDate()) {
            $staff->setUpdateDate($future->getValidFrom());
        }

        return $staff;
    }
}
