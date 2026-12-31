<?php

namespace PHPMaker2024\pollparrotapp2023ward\Entity;

use DateTime;
use DateTimeImmutable;
use DateInterval;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;
use Doctrine\ORM\Mapping\SequenceGenerator;
use Doctrine\DBAL\Types\Types;
use PHPMaker2024\pollparrotapp2023ward\AbstractEntity;
use PHPMaker2024\pollparrotapp2023ward\AdvancedSecurity;
use PHPMaker2024\pollparrotapp2023ward\UserProfile;
use function PHPMaker2024\pollparrotapp2023ward\Config;
use function PHPMaker2024\pollparrotapp2023ward\EntityManager;
use function PHPMaker2024\pollparrotapp2023ward\RemoveXss;
use function PHPMaker2024\pollparrotapp2023ward\HtmlDecode;
use function PHPMaker2024\pollparrotapp2023ward\EncryptPassword;

/**
 * Entity class for "local_governments" table
 */
#[Entity]
#[Table(name: "local_governments")]
class LocalGovernment extends AbstractEntity
{
    #[Id]
    #[Column(type: "integer", unique: true)]
    #[GeneratedValue]
    private int $id;

    #[Column(name: "state_id", type: "integer")]
    private int $stateId;

    #[Column(type: "string")]
    private string $name;

    #[Column(type: "boolean")]
    private bool $status;

    public function __construct()
    {
        $this->status = true;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): static
    {
        $this->id = $value;
        return $this;
    }

    public function getStateId(): int
    {
        return $this->stateId;
    }

    public function setStateId(int $value): static
    {
        $this->stateId = $value;
        return $this;
    }

    public function getName(): string
    {
        return HtmlDecode($this->name);
    }

    public function setName(string $value): static
    {
        $this->name = RemoveXss($value);
        return $this;
    }

    public function getStatus(): bool
    {
        return $this->status;
    }

    public function setStatus(bool $value): static
    {
        $this->status = $value;
        return $this;
    }
}
