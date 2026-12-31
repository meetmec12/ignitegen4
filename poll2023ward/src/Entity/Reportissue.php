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
 * Entity class for "reportissues" table
 */
#[Entity]
#[Table(name: "reportissues")]
class Reportissue extends AbstractEntity
{
    #[Id]
    #[Column(type: "integer", unique: true)]
    #[GeneratedValue]
    private int $id;

    #[Column(name: "State_id", type: "integer", nullable: true)]
    private ?int $stateId;

    #[Column(name: "user_id", type: "integer")]
    private int $userId;

    #[Column(name: "Location", type: "string")]
    private string $location;

    #[Column(type: "string", nullable: true)]
    private ?string $coordinates;

    #[Column(type: "text")]
    private string $report;

    #[Column(type: "string", nullable: true)]
    private ?string $upload;

    #[Column(name: "Created_on", type: "datetime", nullable: true)]
    private ?DateTime $createdOn;

    #[Column(type: "integer", nullable: true)]
    private ?int $isseen;

    public function __construct()
    {
        $this->isseen = 0;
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

    public function getStateId(): ?int
    {
        return $this->stateId;
    }

    public function setStateId(?int $value): static
    {
        $this->stateId = $value;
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

    public function getLocation(): string
    {
        return HtmlDecode($this->location);
    }

    public function setLocation(string $value): static
    {
        $this->location = RemoveXss($value);
        return $this;
    }

    public function getCoordinates(): ?string
    {
        return HtmlDecode($this->coordinates);
    }

    public function setCoordinates(?string $value): static
    {
        $this->coordinates = RemoveXss($value);
        return $this;
    }

    public function getReport(): string
    {
        return HtmlDecode($this->report);
    }

    public function setReport(string $value): static
    {
        $this->report = RemoveXss($value);
        return $this;
    }

    public function getUpload(): ?string
    {
        return HtmlDecode($this->upload);
    }

    public function setUpload(?string $value): static
    {
        $this->upload = RemoveXss($value);
        return $this;
    }

    public function getCreatedOn(): ?DateTime
    {
        return $this->createdOn;
    }

    public function setCreatedOn(?DateTime $value): static
    {
        $this->createdOn = $value;
        return $this;
    }

    public function getIsseen(): ?int
    {
        return $this->isseen;
    }

    public function setIsseen(?int $value): static
    {
        $this->isseen = $value;
        return $this;
    }
}
