<?php

namespace App\Entity;

use App\Repository\FutureChangedFieldsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FutureChangedFieldsRepository::class)]
class FutureChangedFields
{
    #[ORM\Id]
    #[ORM\Column(nullable: true)]
    private ?int $subId = null;

    #[ORM\Id]
    #[ORM\Column(nullable: true)]
    private ?int $futureId = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $fieldName = null;

    #[ORM\Column(length: 254, nullable: true)]
    private ?string $oldValue = null;

    #[ORM\Column(length: 254, nullable: true)]
    private ?string $newValue = null;

    public function getSubId(): ?int
    {
        return $this->subId;
    }

    public function setSubId(?int $subId): static
    {
        $this->subId = $subId;

        return $this;
    }

    public function setFutureId(?int $futureId): static
    {
        $this->futureId = $futureId;

        return $this;
    }

    public function getFutureId(): ?int
    {
        return $this->futureId;
    }

    public function getFieldName(): ?string
    {
        return $this->fieldName;
    }

    public function setFieldName(?string $fieldName): static
    {
        $this->fieldName = $fieldName;

        return $this;
    }

    public function getOldValue(): ?string
    {
        return $this->oldValue;
    }

    public function setOldValue(?string $oldValue): static
    {
        $this->oldValue = $oldValue;

        return $this;
    }

    public function getNewValue(): ?string
    {
        return $this->newValue;
    }

    public function setNewValue(?string $newValue): static
    {
        $this->newValue = $newValue;

        return $this;
    }
}
