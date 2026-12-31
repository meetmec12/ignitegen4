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
 * Entity class for "inputresult" table
 */
#[Entity]
#[Table(name: "inputresult")]
class Inputresult extends AbstractEntity
{
    #[Id]
    #[Column(type: "integer", unique: true)]
    #[GeneratedValue]
    private int $id;

    #[Column(type: "integer")]
    private int $verified;

    #[Column(name: "AccreditedVoters", type: "integer")]
    private int $accreditedVoters;

    #[Column(type: "integer", nullable: true)]
    private ?int $invalidvotes;

    #[Column(name: "State_id", type: "integer")]
    private int $stateId;

    #[Column(name: "LGA_id", type: "integer")]
    private int $lgaId;

    #[Column(name: "Ward_id", type: "integer")]
    private int $wardId;

    #[Column(name: "Unit_id", type: "bigint", unique: true)]
    private string $unitId;

    #[Column(name: "user_id", type: "integer")]
    private int $userId;

    #[Column(name: "ISsubmited", type: "integer")]
    private int $iSsubmited;

    #[Column(type: "string", nullable: true)]
    private ?string $resultscreenshot;

    #[Column(name: "Date", type: "datetime", nullable: true)]
    private ?DateTime $date;

    public function __construct()
    {
        $this->verified = 0;
        $this->accreditedVoters = 0;
        $this->invalidvotes = 0;
        $this->iSsubmited = 0;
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

    public function getVerified(): int
    {
        return $this->verified;
    }

    public function setVerified(int $value): static
    {
        $this->verified = $value;
        return $this;
    }

    public function getAccreditedVoters(): int
    {
        return $this->accreditedVoters;
    }

    public function setAccreditedVoters(int $value): static
    {
        $this->accreditedVoters = $value;
        return $this;
    }

    public function getInvalidvotes(): ?int
    {
        return $this->invalidvotes;
    }

    public function setInvalidvotes(?int $value): static
    {
        $this->invalidvotes = $value;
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

    public function getWardId(): int
    {
        return $this->wardId;
    }

    public function setWardId(int $value): static
    {
        $this->wardId = $value;
        return $this;
    }

    public function getUnitId(): string
    {
        return $this->unitId;
    }

    public function setUnitId(string $value): static
    {
        $this->unitId = $value;
        return $this;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function setUserId(int $value): static
    {
        $this->userId = $value;
        return $this;
    }

    public function getISsubmited(): int
    {
        return $this->iSsubmited;
    }

    public function setISsubmited(int $value): static
    {
        $this->iSsubmited = $value;
        return $this;
    }

    public function getResultscreenshot(): ?string
    {
        return HtmlDecode($this->resultscreenshot);
    }

    public function setResultscreenshot(?string $value): static
    {
        $this->resultscreenshot = RemoveXss($value);
        return $this;
    }

    public function getDate(): ?DateTime
    {
        return $this->date;
    }

    public function setDate(?DateTime $value): static
    {
        $this->date = $value;
        return $this;
    }
}
