<?php

namespace App\Entity;

use App\Repository\HistoryRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HistoryRepository::class)]
class History
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $staffId = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $validFrom = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $validTo = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $changeDate = null;

    #[ORM\Column(length: 50)]
    private ?string $changeUser = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $changeName = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStaffId(): ?int
    {
        return $this->staffId;
    }

    public function setStaffId(?int $staffId): static
    {
        $this->staffId = $staffId;

        return $this;
    }

    public function getValidFrom(): ?\DateTime
    {
        return $this->validFrom;
    }

    public function setValidFrom(?\DateTime $validFrom): static
    {
        $this->validFrom = $validFrom;

        return $this;
    }

    public function getValidTo(): ?\DateTime
    {
        return $this->validTo;
    }

    public function setValidTo(?\DateTime $validTo): static
    {
        $this->validTo = $validTo;

        return $this;
    }

    public function getChangeDate(): ?\DateTime
    {
        return $this->changeDate;
    }

    public function setChangeDate(?\DateTime $changeDate): static
    {
        $this->changeDate = $changeDate;

        return $this;
    }

    public function getChangeUser(): ?string
    {
        return $this->changeUser;
    }

    public function setChangeUser(string $changeUser): static
    {
        $this->changeUser = $changeUser;

        return $this;
    }

    public function getChangeName(): ?string
    {
        return $this->changeName;
    }

    public function setChangeName(?string $changeName): static
    {
        $this->changeName = $changeName;

        return $this;
    }
}
