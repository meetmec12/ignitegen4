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
 * Entity class for "ward" table
 */
#[Entity]
#[Table(name: "ward")]
class Ward extends AbstractEntity
{
    #[Id]
    #[Column(type: "integer", unique: true)]
    #[GeneratedValue]
    private int $id;

    #[Column(name: "state_id", type: "integer")]
    private int $stateId;

    #[Column(name: "lga_id", type: "integer")]
    private int $lgaId;

    #[Column(type: "string")]
    private string $wardname;

    #[Column(type: "integer")]
    private int $status;

    public function __construct()
    {
        $this->status = 1;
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

    public function getLgaId(): int
    {
        return $this->lgaId;
    }

    public function setLgaId(int $value): static
    {
        $this->lgaId = $value;
        return $this;
    }

    public function getWardname(): string
    {
        return HtmlDecode($this->wardname);
    }

    public function setWardname(string $value): static
    {
        $this->wardname = RemoveXss($value);
        return $this;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function setStatus(int $value): static
    {
        $this->status = $value;
        return $this;
    }
}
