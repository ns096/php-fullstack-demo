<?php

namespace App\Entity;

use App\Repository\StaffRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StaffRepository::class)]
class Staff
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $staffId = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $birthday = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $birthPlace = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $birthName = null;

    #[ORM\Column(length: 1, nullable: true)]
    private ?string $gender = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $firstName = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $lastName = null;

    #[ORM\Column(nullable: true)]
    private ?int $steuerId = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $startDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $endDate = null;

    #[ORM\Column(length: 128, nullable: true)]
    private ?string $endReason = null;

    #[ORM\Column(nullable: true)]
    private ?int $weeklyHours = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $insertedBy = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $insertDate = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $updatedBy = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $updateDate = null;

    public function getStaffId(): ?int
    {
        return $this->staffId;
    }

    public function setStaffId(int $id): static
    {
        $this->staffId = $id;

        return $this;
    }

    public function getBirthday(): ?\DateTime
    {
        return $this->birthday;
    }

    public function setBirthday(\DateTime $birthday): static
    {
        $this->birthday = $birthday;

        return $this;
    }

    public function getBirthPlace(): ?string
    {
        return $this->birthPlace;
    }

    public function setBirthPlace(?string $birthPlace): static
    {
        $this->birthPlace = $birthPlace;

        return $this;
    }

    public function getBirthName(): ?string
    {
        return $this->birthName;
    }

    public function setBirthName(?string $birthName): static
    {
        $this->birthName = $birthName;

        return $this;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(?string $gender): static
    {
        $this->gender = $gender;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getSteuerId(): ?int
    {
        return $this->steuerId;
    }

    public function setSteuerId(?int $steuerId): static
    {
        $this->steuerId = $steuerId;

        return $this;
    }

    public function getStartDate(): ?\DateTime
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTime $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?\DateTime
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTime $endDate): static
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getEndReason(): ?string
    {
        return $this->endReason;
    }

    public function setEndReason(?string $endReason): static
    {
        $this->endReason = $endReason;

        return $this;
    }

    public function getWeeklyHours(): ?int
    {
        return $this->weeklyHours;
    }

    public function setWeeklyHours(?int $weeklyHours): static
    {
        $this->weeklyHours = $weeklyHours;

        return $this;
    }

    public function getInsertedBy(): ?string
    {
        return $this->insertedBy;
    }

    public function setInsertedBy(?string $insertedBy): static
    {
        $this->insertedBy = $insertedBy;

        return $this;
    }

    public function getInsertDate(): ?\DateTime
    {
        return $this->insertDate;
    }

    public function setInsertDate(?\DateTime $insertDate): static
    {
        $this->insertDate = $insertDate;

        return $this;
    }

    public function getUpdatedBy(): ?string
    {
        return $this->updatedBy;
    }

    public function setUpdatedBy(?string $updatedBy): static
    {
        $this->updatedBy = $updatedBy;

        return $this;
    }

    public function getUpdateDate(): ?\DateTime
    {
        return $this->updateDate;
    }

    public function setUpdateDate(?\DateTime $updateDate): static
    {
        $this->updateDate = $updateDate;

        return $this;
    }
}
