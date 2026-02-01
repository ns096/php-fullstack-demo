<?php

namespace App\Doctrine\NamingStrategy;

use Doctrine\ORM\Mapping\NamingStrategy;

class CustomNamingStrategy implements NamingStrategy
{
    public function classToTableName(string $className): string
    {
        $class = substr($className, strrpos($className, "\\") + 1);
        return strtolower(preg_replace("/([a-z\d])([A-Z])/", '$1_$2', $class));
    }

    public function propertyToColumnName(
        string $propertyName,
        string $className,
    ): string {
        // Keep as written
        return $propertyName;
    }

    public function referenceColumnName(): string
    {
        return "id";
    }

    public function joinColumnName(
        string $propertyName,
        ?string $className = null,
    ): string {
        return $propertyName . "_" . $this->referenceColumnName();
    }

    public function joinTableName(
        string $sourceEntity,
        string $targetEntity,
        string $propertyName,
    ): string {
        return $this->classToTableName($sourceEntity) .
            "_" .
            $this->classToTableName($targetEntity);
    }

    public function joinKeyColumnName(
        string $entityName,
        ?string $referencedColumnName,
    ): string {
        return $this->classToTableName($entityName) .
            ($referencedColumnName ?? "Id");
    }

    public function embeddedFieldToColumnName(
        string $propertyName,
        string $embeddedColumnName,
        string $className,
        string $embeddedClassName,
    ): string {}
}
